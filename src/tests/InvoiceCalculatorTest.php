<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../InvoiceCalculator.php';

class InvoiceCalculatorTest extends TestCase {

    // ① 合計金額が正しく計算されることをテスト
    public function testAddItemAndCalculateTotal() {
        $calculator = new InvoiceCalculator();
        $calculator->addItem('ItemA', 100);
        $calculator->addItem('ItemB', 200);
        $calculator->addItem('ItemC', 300);

        $this->assertEquals(600, $calculator->calculateTotal());
    }

    // ② 有効な割引コードが正しく適用されることをテスト
    public function testApplyDiscountWithValidCode() {
        $calculator = new InvoiceCalculator();
        $calculator->addItem('ItemA', 100);
        $calculator->addItem('ItemB', 200); // 合計 300

        $discountedTotal = $calculator->applyDiscount('DISCOUNT10'); // 10%引き → 270

        $this->assertEquals(270, $discountedTotal);
    }

    // ③ 無効な割引コードで例外が発生することをテスト
    public function testApplyDiscountWithInvalidCode() {
        $this->expectException(Exception::class);

        $calculator = new InvoiceCalculator();
        $calculator->addItem('Item1', 100);
        $calculator->applyDiscount('INVALID_CODE');
    }
}
