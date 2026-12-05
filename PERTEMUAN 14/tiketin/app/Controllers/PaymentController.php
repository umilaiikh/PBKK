<?php

namespace App\Controllers;

use App\Services\BookingService;

/**
 * Webhook payment gateway.
 * Header: X-Signature = HMAC-SHA256(body, payment.webhookSecret)
 * Body JSON: {"event_id":"...","reference":"PAY-XXXX","amount":105000,"status":"paid"}
 */
class PaymentController extends BaseController
{
    public function webhook()
    {
        $raw    = (string) $this->request->getBody();
        $secret = (string) env('payment.webhookSecret', '');
        $sig    = $this->request->getHeaderLine('X-Signature');
        $valid  = $secret !== '' && hash_equals(hash_hmac('sha256', $raw, $secret), $sig);
        $data   = json_decode($raw, true) ?: [];
        $db     = db_connect();
        $now    = date('Y-m-d H:i:s');

        if (! $valid) {
            $db->table('payment_logs')->insert(['payload' => $raw, 'signature_valid' => 0, 'processed_at' => $now]);

            return $this->response->setStatusCode(401)->setJSON(['message' => 'Invalid signature']);
        }

        $eventId = (string) ($data['event_id'] ?? '');
        $ref     = (string) ($data['reference'] ?? '');
        if ($eventId === '' || $ref === '') {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Bad payload']);
        }
        // Idempotency: event yang sama tidak diproses dua kali
        if ($db->table('payment_logs')->where('gateway_event_id', $eventId)->countAllResults() > 0) {
            return $this->response->setJSON(['message' => 'Duplicate event ignored']);
        }
        $pay = $db->table('payments')->where('payment_reference', $ref)->get()->getRowArray();
        $db->table('payment_logs')->insert([
            'payment_id' => $pay['id'] ?? null, 'gateway_event_id' => $eventId, 'payload' => $raw,
            'signature_valid' => 1, 'processed_at' => $now,
        ]);
        if (! $pay) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Payment not found']);
        }

        if (($data['status'] ?? '') === 'paid') {
            $res = (new BookingService())->markPaid((int) $pay['booking_id'], $pay['payment_method'], $ref, (float) ($data['amount'] ?? 0));

            return $this->response->setStatusCode($res['ok'] ? 200 : 422)->setJSON($res);
        }
        if (in_array($data['status'] ?? '', ['failed', 'expired'], true)) {
            $db->table('payments')->where('id', $pay['id'])->update(['payment_status' => $data['status']]);
        }

        return $this->response->setJSON(['message' => 'OK']);
    }
}
