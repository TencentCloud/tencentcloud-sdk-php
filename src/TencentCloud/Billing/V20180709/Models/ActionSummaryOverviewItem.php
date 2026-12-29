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
namespace TencentCloud\Billing\V20180709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按交易类型汇总消费详情
 *
 * @method string getActionType() 获取交易类型编码
 * @method void setActionType(string $ActionType) 设置交易类型编码
 * @method string getActionTypeName() 获取交易类型：如包年包月新购、包年包月续费、按量计费扣费等类型
 * @method void setActionTypeName(string $ActionTypeName) 设置交易类型：如包年包月新购、包年包月续费、按量计费扣费等类型
 * @method string getRealTotalCostRatio() 获取费用所占百分比，两位小数
 * @method void setRealTotalCostRatio(string $RealTotalCostRatio) 设置费用所占百分比，两位小数
 * @method string getRealTotalCost() 获取<p>优惠后总价，单位：元</p>
 * @method void setRealTotalCost(string $RealTotalCost) 设置<p>优惠后总价，单位：元</p>
 * @method string getCashPayAmount() 获取<p>现金账户支出：通过现金账户支付的金额，单位：元</p>
 * @method void setCashPayAmount(string $CashPayAmount) 设置<p>现金账户支出：通过现金账户支付的金额，单位：元</p>
 * @method string getIncentivePayAmount() 获取<p>赠送账户支出：使用赠送金支付的金额，单位：元</p>
 * @method void setIncentivePayAmount(string $IncentivePayAmount) 设置<p>赠送账户支出：使用赠送金支付的金额，单位：元</p>
 * @method string getVoucherPayAmount() 获取<p>优惠券支出：使用各类优惠券（如代金券、现金券等）支付的金额，单位：元</p>
 * @method void setVoucherPayAmount(string $VoucherPayAmount) 设置<p>优惠券支出：使用各类优惠券（如代金券、现金券等）支付的金额，单位：元</p>
 * @method string getTransferPayAmount() 获取<p>分成金账户支出：通过分成金账户支付的金额，单位：元</p>
 * @method void setTransferPayAmount(string $TransferPayAmount) 设置<p>分成金账户支出：通过分成金账户支付的金额，单位：元</p>
 * @method string getBillMonth() 获取账单月份，格式2019-08
 * @method void setBillMonth(string $BillMonth) 设置账单月份，格式2019-08
 * @method string getTotalCost() 获取原价，单位为元。TotalCost字段自账单3.0（即2021-05）之后开始生效，账单3.0之前返回"-"。合同价的情况下，TotalCost字段与官网价格存在差异，也返回“-”。
 * @method void setTotalCost(string $TotalCost) 设置原价，单位为元。TotalCost字段自账单3.0（即2021-05）之后开始生效，账单3.0之前返回"-"。合同价的情况下，TotalCost字段与官网价格存在差异，也返回“-”。
 */
class ActionSummaryOverviewItem extends AbstractModel
{
    /**
     * @var string 交易类型编码
     */
    public $ActionType;

    /**
     * @var string 交易类型：如包年包月新购、包年包月续费、按量计费扣费等类型
     */
    public $ActionTypeName;

    /**
     * @var string 费用所占百分比，两位小数
     */
    public $RealTotalCostRatio;

    /**
     * @var string <p>优惠后总价，单位：元</p>
     */
    public $RealTotalCost;

    /**
     * @var string <p>现金账户支出：通过现金账户支付的金额，单位：元</p>
     */
    public $CashPayAmount;

    /**
     * @var string <p>赠送账户支出：使用赠送金支付的金额，单位：元</p>
     */
    public $IncentivePayAmount;

    /**
     * @var string <p>优惠券支出：使用各类优惠券（如代金券、现金券等）支付的金额，单位：元</p>
     */
    public $VoucherPayAmount;

    /**
     * @var string <p>分成金账户支出：通过分成金账户支付的金额，单位：元</p>
     */
    public $TransferPayAmount;

    /**
     * @var string 账单月份，格式2019-08
     */
    public $BillMonth;

    /**
     * @var string 原价，单位为元。TotalCost字段自账单3.0（即2021-05）之后开始生效，账单3.0之前返回"-"。合同价的情况下，TotalCost字段与官网价格存在差异，也返回“-”。
     */
    public $TotalCost;

    /**
     * @param string $ActionType 交易类型编码
     * @param string $ActionTypeName 交易类型：如包年包月新购、包年包月续费、按量计费扣费等类型
     * @param string $RealTotalCostRatio 费用所占百分比，两位小数
     * @param string $RealTotalCost <p>优惠后总价，单位：元</p>
     * @param string $CashPayAmount <p>现金账户支出：通过现金账户支付的金额，单位：元</p>
     * @param string $IncentivePayAmount <p>赠送账户支出：使用赠送金支付的金额，单位：元</p>
     * @param string $VoucherPayAmount <p>优惠券支出：使用各类优惠券（如代金券、现金券等）支付的金额，单位：元</p>
     * @param string $TransferPayAmount <p>分成金账户支出：通过分成金账户支付的金额，单位：元</p>
     * @param string $BillMonth 账单月份，格式2019-08
     * @param string $TotalCost 原价，单位为元。TotalCost字段自账单3.0（即2021-05）之后开始生效，账单3.0之前返回"-"。合同价的情况下，TotalCost字段与官网价格存在差异，也返回“-”。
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
        if (array_key_exists("ActionType",$param) and $param["ActionType"] !== null) {
            $this->ActionType = $param["ActionType"];
        }

        if (array_key_exists("ActionTypeName",$param) and $param["ActionTypeName"] !== null) {
            $this->ActionTypeName = $param["ActionTypeName"];
        }

        if (array_key_exists("RealTotalCostRatio",$param) and $param["RealTotalCostRatio"] !== null) {
            $this->RealTotalCostRatio = $param["RealTotalCostRatio"];
        }

        if (array_key_exists("RealTotalCost",$param) and $param["RealTotalCost"] !== null) {
            $this->RealTotalCost = $param["RealTotalCost"];
        }

        if (array_key_exists("CashPayAmount",$param) and $param["CashPayAmount"] !== null) {
            $this->CashPayAmount = $param["CashPayAmount"];
        }

        if (array_key_exists("IncentivePayAmount",$param) and $param["IncentivePayAmount"] !== null) {
            $this->IncentivePayAmount = $param["IncentivePayAmount"];
        }

        if (array_key_exists("VoucherPayAmount",$param) and $param["VoucherPayAmount"] !== null) {
            $this->VoucherPayAmount = $param["VoucherPayAmount"];
        }

        if (array_key_exists("TransferPayAmount",$param) and $param["TransferPayAmount"] !== null) {
            $this->TransferPayAmount = $param["TransferPayAmount"];
        }

        if (array_key_exists("BillMonth",$param) and $param["BillMonth"] !== null) {
            $this->BillMonth = $param["BillMonth"];
        }

        if (array_key_exists("TotalCost",$param) and $param["TotalCost"] !== null) {
            $this->TotalCost = $param["TotalCost"];
        }
    }
}
