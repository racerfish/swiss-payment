<?php

namespace Z38\SwissPayment\Tests\TransactionInformation;

use Z38\SwissPayment\IBAN;
use Z38\SwissPayment\IID;
use Z38\SwissPayment\Money;
use Z38\SwissPayment\StructuredPostalAddress;
use Z38\SwissPayment\Tests\TestCase;
use Z38\SwissPayment\TransactionInformation\BankCreditTransferWithQRR;

/**
 * @coversDefaultClass \Z38\SwissPayment\TransactionInformation\BankCreditTransferWithQRR
 */
class BankCreditTransferWithQRRTest extends TestCase
{
    /**
     * @dataProvider qrIbans
     * @covers ::__construct
     */
    public function testAcceptsSwissAndLiechtensteinQrIbans($iban)
    {
        $this->assertInstanceOf(BankCreditTransferWithQRR::class, $this->createTransfer($iban));
    }

    public function qrIbans()
    {
        return [
            ['CH44 3199 9123 0008 8901 2'],
            ['LI34 3080 8001 0028 6800 1'],
        ];
    }

    /**
     * @dataProvider nonQrIbans
     * @covers ::__construct
     */
    public function testRejectsIbansWhichAreNotQrIbans($iban)
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The IBAN must be a QR-IBAN');

        $this->createTransfer($iban);
    }

    public function nonQrIbans()
    {
        return [
            ['CH31 8123 9000 0012 4568 9'],
            ['LI21 0881 0000 2324 013A A'],
        ];
    }

    private function createTransfer($iban)
    {
        $creditorIban = new IBAN($iban);

        return new BankCreditTransferWithQRR(
            'instr-001',
            'e2e-001',
            new Money\CHF(130000),
            'Muster Transport AG',
            new StructuredPostalAddress('Wiesenweg', '14b', '8058', 'Zürich-Flughafen'),
            $creditorIban,
            IID::fromIBAN($creditorIban),
            '210000000003139471430009017'
        );
    }
}
