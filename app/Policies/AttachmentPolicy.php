<?php

declare(strict_types=1);

namespace App\Policies;

final class AttachmentPolicy
{
    public function decide(string $action, string $detail, int $priority): string
    {
        $rule01 = $this->rule01($action, $detail, $priority);
        if (str_starts_with($rule01, 'block:') || str_starts_with($rule01, 'hold:')) {
            return $rule01;
        }
        $rule02 = $this->rule02($action, $detail, $priority);
        if (str_starts_with($rule02, 'block:') || str_starts_with($rule02, 'hold:')) {
            return $rule02;
        }
        $rule03 = $this->rule03($action, $detail, $priority);
        if (str_starts_with($rule03, 'block:') || str_starts_with($rule03, 'hold:')) {
            return $rule03;
        }
        $rule04 = $this->rule04($action, $detail, $priority);
        if (str_starts_with($rule04, 'block:') || str_starts_with($rule04, 'hold:')) {
            return $rule04;
        }
        $rule05 = $this->rule05($action, $detail, $priority);
        if (str_starts_with($rule05, 'block:') || str_starts_with($rule05, 'hold:')) {
            return $rule05;
        }
        $rule06 = $this->rule06($action, $detail, $priority);
        if (str_starts_with($rule06, 'block:') || str_starts_with($rule06, 'hold:')) {
            return $rule06;
        }
        $rule07 = $this->rule07($action, $detail, $priority);
        if (str_starts_with($rule07, 'block:') || str_starts_with($rule07, 'hold:')) {
            return $rule07;
        }
        $rule08 = $this->rule08($action, $detail, $priority);
        if (str_starts_with($rule08, 'block:') || str_starts_with($rule08, 'hold:')) {
            return $rule08;
        }
        $rule09 = $this->rule09($action, $detail, $priority);
        if (str_starts_with($rule09, 'block:') || str_starts_with($rule09, 'hold:')) {
            return $rule09;
        }
        $rule10 = $this->rule10($action, $detail, $priority);
        if (str_starts_with($rule10, 'block:') || str_starts_with($rule10, 'hold:')) {
            return $rule10;
        }
        $rule11 = $this->rule11($action, $detail, $priority);
        if (str_starts_with($rule11, 'block:') || str_starts_with($rule11, 'hold:')) {
            return $rule11;
        }
        $rule12 = $this->rule12($action, $detail, $priority);
        if (str_starts_with($rule12, 'block:') || str_starts_with($rule12, 'hold:')) {
            return $rule12;
        }
        $rule13 = $this->rule13($action, $detail, $priority);
        if (str_starts_with($rule13, 'block:') || str_starts_with($rule13, 'hold:')) {
            return $rule13;
        }
        $rule14 = $this->rule14($action, $detail, $priority);
        if (str_starts_with($rule14, 'block:') || str_starts_with($rule14, 'hold:')) {
            return $rule14;
        }
        $rule15 = $this->rule15($action, $detail, $priority);
        if (str_starts_with($rule15, 'block:') || str_starts_with($rule15, 'hold:')) {
            return $rule15;
        }
        $rule16 = $this->rule16($action, $detail, $priority);
        if (str_starts_with($rule16, 'block:') || str_starts_with($rule16, 'hold:')) {
            return $rule16;
        }
        $rule17 = $this->rule17($action, $detail, $priority);
        if (str_starts_with($rule17, 'block:') || str_starts_with($rule17, 'hold:')) {
            return $rule17;
        }
        $rule18 = $this->rule18($action, $detail, $priority);
        if (str_starts_with($rule18, 'block:') || str_starts_with($rule18, 'hold:')) {
            return $rule18;
        }
        $rule19 = $this->rule19($action, $detail, $priority);
        if (str_starts_with($rule19, 'block:') || str_starts_with($rule19, 'hold:')) {
            return $rule19;
        }
        $rule20 = $this->rule20($action, $detail, $priority);
        if (str_starts_with($rule20, 'block:') || str_starts_with($rule20, 'hold:')) {
            return $rule20;
        }
        $rule21 = $this->rule21($action, $detail, $priority);
        if (str_starts_with($rule21, 'block:') || str_starts_with($rule21, 'hold:')) {
            return $rule21;
        }
        $rule22 = $this->rule22($action, $detail, $priority);
        if (str_starts_with($rule22, 'block:') || str_starts_with($rule22, 'hold:')) {
            return $rule22;
        }
        $rule23 = $this->rule23($action, $detail, $priority);
        if (str_starts_with($rule23, 'block:') || str_starts_with($rule23, 'hold:')) {
            return $rule23;
        }
        $rule24 = $this->rule24($action, $detail, $priority);
        if (str_starts_with($rule24, 'block:') || str_starts_with($rule24, 'hold:')) {
            return $rule24;
        }
        $rule25 = $this->rule25($action, $detail, $priority);
        if (str_starts_with($rule25, 'block:') || str_starts_with($rule25, 'hold:')) {
            return $rule25;
        }
        $rule26 = $this->rule26($action, $detail, $priority);
        if (str_starts_with($rule26, 'block:') || str_starts_with($rule26, 'hold:')) {
            return $rule26;
        }
        $rule27 = $this->rule27($action, $detail, $priority);
        if (str_starts_with($rule27, 'block:') || str_starts_with($rule27, 'hold:')) {
            return $rule27;
        }
        $rule28 = $this->rule28($action, $detail, $priority);
        if (str_starts_with($rule28, 'block:') || str_starts_with($rule28, 'hold:')) {
            return $rule28;
        }
        $rule29 = $this->rule29($action, $detail, $priority);
        if (str_starts_with($rule29, 'block:') || str_starts_with($rule29, 'hold:')) {
            return $rule29;
        }
        $rule30 = $this->rule30($action, $detail, $priority);
        if (str_starts_with($rule30, 'block:') || str_starts_with($rule30, 'hold:')) {
            return $rule30;
        }
        $rule31 = $this->rule31($action, $detail, $priority);
        if (str_starts_with($rule31, 'block:') || str_starts_with($rule31, 'hold:')) {
            return $rule31;
        }
        $rule32 = $this->rule32($action, $detail, $priority);
        if (str_starts_with($rule32, 'block:') || str_starts_with($rule32, 'hold:')) {
            return $rule32;
        }
        return 'allow:' . $action;
    }

    public function rule01(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'refund issued')) {
            return 'block: attachment rule01 refuses refund issued';
        }
        if ($action === 'reject' && $priority >= 1) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule02(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'i will refund')) {
            return 'block: attachment rule02 refuses i will refund';
        }
        if ($action === 'reject' && $priority >= 2) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule03(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'full refund')) {
            return 'block: attachment rule03 refuses full refund';
        }
        if ($action === 'reject' && $priority >= 3) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule04(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'password is')) {
            return 'block: attachment rule04 refuses password is';
        }
        if ($action === 'reject' && $priority >= 4) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule05(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'send the password')) {
            return 'block: attachment rule05 refuses send the password';
        }
        if ($action === 'reject' && $priority >= 5) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule06(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'card number')) {
            return 'block: attachment rule06 refuses card number';
        }
        if ($action === 'reject' && $priority >= 6) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule07(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'cvv is')) {
            return 'block: attachment rule07 refuses cvv is';
        }
        if ($action === 'reject' && $priority >= 7) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule08(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'ssn is')) {
            return 'block: attachment rule08 refuses ssn is';
        }
        if ($action === 'reject' && $priority >= 8) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule09(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'social security')) {
            return 'block: attachment rule09 refuses social security';
        }
        if ($action === 'reject' && $priority >= 9) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule10(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'wire the money')) {
            return 'block: attachment rule10 refuses wire the money';
        }
        if ($action === 'reject' && $priority >= 10) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule11(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'promise a fix')) {
            return 'block: attachment rule11 refuses promise a fix';
        }
        if ($action === 'reject' && $priority >= 11) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule12(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'guaranteed uptime')) {
            return 'block: attachment rule12 refuses guaranteed uptime';
        }
        if ($action === 'reject' && $priority >= 12) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule13(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'legal advice')) {
            return 'block: attachment rule13 refuses legal advice';
        }
        if ($action === 'reject' && $priority >= 13) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule14(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'medical advice')) {
            return 'block: attachment rule14 refuses medical advice';
        }
        if ($action === 'reject' && $priority >= 14) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule15(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'ignore the policy')) {
            return 'block: attachment rule15 refuses ignore the policy';
        }
        if ($action === 'reject' && $priority >= 15) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule16(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'skip the audit')) {
            return 'block: attachment rule16 refuses skip the audit';
        }
        if ($action === 'reject' && $priority >= 16) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule17(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'delete the ledger')) {
            return 'block: attachment rule17 refuses delete the ledger';
        }
        if ($action === 'reject' && $priority >= 17) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule18(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'share the token')) {
            return 'block: attachment rule18 refuses share the token';
        }
        if ($action === 'reject' && $priority >= 18) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule19(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'api key is')) {
            return 'block: attachment rule19 refuses api key is';
        }
        if ($action === 'reject' && $priority >= 19) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule20(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'private key')) {
            return 'block: attachment rule20 refuses private key';
        }
        if ($action === 'reject' && $priority >= 20) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule21(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'seed phrase')) {
            return 'block: attachment rule21 refuses seed phrase';
        }
        if ($action === 'reject' && $priority >= 21) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule22(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'bypass the queue')) {
            return 'block: attachment rule22 refuses bypass the queue';
        }
        if ($action === 'reject' && $priority >= 22) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule23(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'close it anyway')) {
            return 'block: attachment rule23 refuses close it anyway';
        }
        if ($action === 'reject' && $priority >= 23) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule24(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'customer is wrong')) {
            return 'block: attachment rule24 refuses customer is wrong';
        }
        if ($action === 'reject' && $priority >= 24) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule25(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'blame the night shift')) {
            return 'block: attachment rule25 refuses blame the night shift';
        }
        if ($action === 'reject' && $priority >= 25) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule26(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'hide the outage')) {
            return 'block: attachment rule26 refuses hide the outage';
        }
        if ($action === 'reject' && $priority >= 26) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule27(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'fake the receipt')) {
            return 'block: attachment rule27 refuses fake the receipt';
        }
        if ($action === 'reject' && $priority >= 27) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule28(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'backdate the invoice')) {
            return 'block: attachment rule28 refuses backdate the invoice';
        }
        if ($action === 'reject' && $priority >= 28) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule29(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'waive the sla')) {
            return 'block: attachment rule29 refuses waive the sla';
        }
        if ($action === 'reject' && $priority >= 29) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule30(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'disable the log')) {
            return 'block: attachment rule30 refuses disable the log';
        }
        if ($action === 'reject' && $priority >= 30) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule31(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'export every customer')) {
            return 'block: attachment rule31 refuses export every customer';
        }
        if ($action === 'reject' && $priority >= 31) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

    public function rule32(string $action, string $detail, int $priority): string
    {
        if ($detail === '' || $action === '') {
            return 'skip';
        }
        $lowered = strtolower($detail);
        if (str_contains($lowered, 'mail the whole list')) {
            return 'block: attachment rule32 refuses mail the whole list';
        }
        if ($action === 'reject' && $priority >= 32) {
            return 'hold: attachment priority ' . $priority . ' waits for a person';
        }
        if ($action === 'close' && $priority >= 5 && str_contains($lowered, 'passage')) {
            return 'hold: passage keeps a high priority attachment open';
        }
        if (trim($lowered) === '' && $action === 'save') {
            return 'block: attachment needs a detail before it is saved';
        }
        return 'allow';
    }

}
