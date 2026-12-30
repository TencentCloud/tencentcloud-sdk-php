<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 计费询价结果
 *
 * @method integer getTotalPrice() 获取<p>预付费模式下资源总价，不包含优惠，单位:分</p>
 * @method void setTotalPrice(integer $TotalPrice) 设置<p>预付费模式下资源总价，不包含优惠，单位:分</p>
 * @method float getDiscount() 获取<p>总的折扣，100表示100%不打折</p>
 * @method void setDiscount(float $Discount) 设置<p>总的折扣，100表示100%不打折</p>
 * @method integer getTotalPriceDiscount() 获取<p>预付费模式下的优惠后总价, 单位: 分,例如用户享有折扣 =TotalPrice × Discount</p>
 * @method void setTotalPriceDiscount(integer $TotalPriceDiscount) 设置<p>预付费模式下的优惠后总价, 单位: 分,例如用户享有折扣 =TotalPrice × Discount</p>
 * @method integer getUnitPrice() 获取<p>后付费模式下的单位资源价格，不包含优惠，单位:分</p>
 * @method void setUnitPrice(integer $UnitPrice) 设置<p>后付费模式下的单位资源价格，不包含优惠，单位:分</p>
 * @method integer getUnitPriceDiscount() 获取<p>优惠后，后付费模式下的单位资源价格, 单位: 分,例如用户享有折扣=UnitPrice × Discount</p>
 * @method void setUnitPriceDiscount(integer $UnitPriceDiscount) 设置<p>优惠后，后付费模式下的单位资源价格, 单位: 分,例如用户享有折扣=UnitPrice × Discount</p>
 * @method string getChargeUnit() 获取<p>计费价格单位</p>
 * @method void setChargeUnit(string $ChargeUnit) 设置<p>计费价格单位</p>
 * @method string getUnitPriceHighPrecision() 获取<p>高精度下不包含优惠价格</p>
 * @method void setUnitPriceHighPrecision(string $UnitPriceHighPrecision) 设置<p>高精度下不包含优惠价格</p>
 * @method string getUnitPriceDiscountHighPrecision() 获取<p>高精度下优惠后价格</p>
 * @method void setUnitPriceDiscountHighPrecision(string $UnitPriceDiscountHighPrecision) 设置<p>高精度下优惠后价格</p>
 * @method string getAmountUnit() 获取<p>货币单位</p>
 * @method void setAmountUnit(string $AmountUnit) 设置<p>货币单位</p>
 */
class TradePrice extends AbstractModel
{
    /**
     * @var integer <p>预付费模式下资源总价，不包含优惠，单位:分</p>
     */
    public $TotalPrice;

    /**
     * @var float <p>总的折扣，100表示100%不打折</p>
     */
    public $Discount;

    /**
     * @var integer <p>预付费模式下的优惠后总价, 单位: 分,例如用户享有折扣 =TotalPrice × Discount</p>
     */
    public $TotalPriceDiscount;

    /**
     * @var integer <p>后付费模式下的单位资源价格，不包含优惠，单位:分</p>
     */
    public $UnitPrice;

    /**
     * @var integer <p>优惠后，后付费模式下的单位资源价格, 单位: 分,例如用户享有折扣=UnitPrice × Discount</p>
     */
    public $UnitPriceDiscount;

    /**
     * @var string <p>计费价格单位</p>
     */
    public $ChargeUnit;

    /**
     * @var string <p>高精度下不包含优惠价格</p>
     */
    public $UnitPriceHighPrecision;

    /**
     * @var string <p>高精度下优惠后价格</p>
     */
    public $UnitPriceDiscountHighPrecision;

    /**
     * @var string <p>货币单位</p>
     */
    public $AmountUnit;

    /**
     * @param integer $TotalPrice <p>预付费模式下资源总价，不包含优惠，单位:分</p>
     * @param float $Discount <p>总的折扣，100表示100%不打折</p>
     * @param integer $TotalPriceDiscount <p>预付费模式下的优惠后总价, 单位: 分,例如用户享有折扣 =TotalPrice × Discount</p>
     * @param integer $UnitPrice <p>后付费模式下的单位资源价格，不包含优惠，单位:分</p>
     * @param integer $UnitPriceDiscount <p>优惠后，后付费模式下的单位资源价格, 单位: 分,例如用户享有折扣=UnitPrice × Discount</p>
     * @param string $ChargeUnit <p>计费价格单位</p>
     * @param string $UnitPriceHighPrecision <p>高精度下不包含优惠价格</p>
     * @param string $UnitPriceDiscountHighPrecision <p>高精度下优惠后价格</p>
     * @param string $AmountUnit <p>货币单位</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("TotalPrice",$param) and $param["TotalPrice"] !== null) {
            $this->TotalPrice = $param["TotalPrice"];
        }

        if (array_key_exists("Discount",$param) and $param["Discount"] !== null) {
            $this->Discount = $param["Discount"];
        }

        if (array_key_exists("TotalPriceDiscount",$param) and $param["TotalPriceDiscount"] !== null) {
            $this->TotalPriceDiscount = $param["TotalPriceDiscount"];
        }

        if (array_key_exists("UnitPrice",$param) and $param["UnitPrice"] !== null) {
            $this->UnitPrice = $param["UnitPrice"];
        }

        if (array_key_exists("UnitPriceDiscount",$param) and $param["UnitPriceDiscount"] !== null) {
            $this->UnitPriceDiscount = $param["UnitPriceDiscount"];
        }

        if (array_key_exists("ChargeUnit",$param) and $param["ChargeUnit"] !== null) {
            $this->ChargeUnit = $param["ChargeUnit"];
        }

        if (array_key_exists("UnitPriceHighPrecision",$param) and $param["UnitPriceHighPrecision"] !== null) {
            $this->UnitPriceHighPrecision = $param["UnitPriceHighPrecision"];
        }

        if (array_key_exists("UnitPriceDiscountHighPrecision",$param) and $param["UnitPriceDiscountHighPrecision"] !== null) {
            $this->UnitPriceDiscountHighPrecision = $param["UnitPriceDiscountHighPrecision"];
        }

        if (array_key_exists("AmountUnit",$param) and $param["AmountUnit"] !== null) {
            $this->AmountUnit = $param["AmountUnit"];
        }
    }
}
