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
 * 分账账单明细
 *
 * @method string getTreeNodeUniqKey() 获取<p>分账单元唯一标识</p>
 * @method void setTreeNodeUniqKey(string $TreeNodeUniqKey) 设置<p>分账单元唯一标识</p>
 * @method string getTreeNodeUniqKeyName() 获取<p>分账单元名称</p>
 * @method void setTreeNodeUniqKeyName(string $TreeNodeUniqKeyName) 设置<p>分账单元名称</p>
 * @method string getBillDate() 获取<p>日期：结算日期</p>
 * @method void setBillDate(string $BillDate) 设置<p>日期：结算日期</p>
 * @method string getPayerUin() 获取<p>支付者 UIN：支付者的账号 ID，账号 ID 是用户在腾讯云的唯一账号标识</p>
 * @method void setPayerUin(string $PayerUin) 设置<p>支付者 UIN：支付者的账号 ID，账号 ID 是用户在腾讯云的唯一账号标识</p>
 * @method string getOwnerUin() 获取<p>使用者 UIN：实际使用资源的账号 ID</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>使用者 UIN：实际使用资源的账号 ID</p>
 * @method string getOperateUin() 获取<p>操作者 UIN：操作者账号 ID（预付费资源下单或后付费操作开通资源账号的ID或者角色 ID）</p>
 * @method void setOperateUin(string $OperateUin) 设置<p>操作者 UIN：操作者账号 ID（预付费资源下单或后付费操作开通资源账号的ID或者角色 ID）</p>
 * @method string getBusinessCode() 获取<p>产品编码</p>
 * @method void setBusinessCode(string $BusinessCode) 设置<p>产品编码</p>
 * @method string getBusinessCodeName() 获取<p>产品名称：用户所采购的各类云产品</p>
 * @method void setBusinessCodeName(string $BusinessCodeName) 设置<p>产品名称：用户所采购的各类云产品</p>
 * @method string getPayMode() 获取<p>计费模式编码</p>
 * @method void setPayMode(string $PayMode) 设置<p>计费模式编码</p>
 * @method string getPayModeName() 获取<p>计费模式：资源的计费模式，区分为包年包月和按量计费</p>
 * @method void setPayModeName(string $PayModeName) 设置<p>计费模式：资源的计费模式，区分为包年包月和按量计费</p>
 * @method integer getProjectId() 获取<p>项目ID</p>
 * @method void setProjectId(integer $ProjectId) 设置<p>项目ID</p>
 * @method string getProjectName() 获取<p>项目名称：资源归属的项目，用户在控制台给资源自主分配项目，未分配则是默认项目</p>
 * @method void setProjectName(string $ProjectName) 设置<p>项目名称：资源归属的项目，用户在控制台给资源自主分配项目，未分配则是默认项目</p>
 * @method integer getRegionId() 获取<p>地域ID</p>
 * @method void setRegionId(integer $RegionId) 设置<p>地域ID</p>
 * @method string getRegionName() 获取<p>地域名称：资源所属地域</p>
 * @method void setRegionName(string $RegionName) 设置<p>地域名称：资源所属地域</p>
 * @method integer getZoneId() 获取<p>可用区ID</p>
 * @method void setZoneId(integer $ZoneId) 设置<p>可用区ID</p>
 * @method string getZoneName() 获取<p>可用区：资源所属可用区</p>
 * @method void setZoneName(string $ZoneName) 设置<p>可用区：资源所属可用区</p>
 * @method string getResourceId() 获取<p>资源ID：不同产品因资源形态不同，资源内容不完全相同，如云服务器 CVM 为对应的实例 ID； 若该产品被分拆，则展示产品分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID：不同产品因资源形态不同，资源内容不完全相同，如云服务器 CVM 为对应的实例 ID； 若该产品被分拆，则展示产品分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
 * @method string getResourceName() 获取<p>实例名称：用户在控制台为资源设置的名称，如未设置默认为空；若该产品被分拆，则展示分拆产品分拆后的分拆项资源别名</p>
 * @method void setResourceName(string $ResourceName) 设置<p>实例名称：用户在控制台为资源设置的名称，如未设置默认为空；若该产品被分拆，则展示分拆产品分拆后的分拆项资源别名</p>
 * @method string getInstanceType() 获取<p>实例类型编码</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例类型编码</p>
 * @method string getInstanceTypeName() 获取<p>实例类型：购买的产品服务对应的实例类型，包括资源包、RI、SP、竞价实例。常规实例默认展示“-”</p>
 * @method void setInstanceTypeName(string $InstanceTypeName) 设置<p>实例类型：购买的产品服务对应的实例类型，包括资源包、RI、SP、竞价实例。常规实例默认展示“-”</p>
 * @method string getSplitItemId() 获取<p>分拆项 ID：涉及分拆产品的分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSplitItemId(string $SplitItemId) 设置<p>分拆项 ID：涉及分拆产品的分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSplitItemName() 获取<p>分拆项名称：涉及分拆产品的分拆后的分拆项</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSplitItemName(string $SplitItemName) 设置<p>分拆项名称：涉及分拆产品的分拆后的分拆项</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProductCode() 获取<p>子产品编码</p>
 * @method void setProductCode(string $ProductCode) 设置<p>子产品编码</p>
 * @method string getProductCodeName() 获取<p>子产品名称：用户采购的具体产品细分类型</p>
 * @method void setProductCodeName(string $ProductCodeName) 设置<p>子产品名称：用户采购的具体产品细分类型</p>
 * @method string getActionType() 获取<p>交易类型编码</p>
 * @method void setActionType(string $ActionType) 设置<p>交易类型编码</p>
 * @method string getActionTypeName() 获取<p>交易类型：明细交易类型</p>
 * @method void setActionTypeName(string $ActionTypeName) 设置<p>交易类型：明细交易类型</p>
 * @method string getOrderId() 获取<p>订单 ID：包年包月计费模式下订购的订单号</p>
 * @method void setOrderId(string $OrderId) 设置<p>订单 ID：包年包月计费模式下订购的订单号</p>
 * @method string getBillId() 获取<p>交易 ID：结算扣费单号</p>
 * @method void setBillId(string $BillId) 设置<p>交易 ID：结算扣费单号</p>
 * @method string getPayTime() 获取<p>扣费时间：结算扣费时间</p>
 * @method void setPayTime(string $PayTime) 设置<p>扣费时间：结算扣费时间</p>
 * @method string getFeeBeginTime() 获取<p>开始使用时间：产品服务开始使用时间</p>
 * @method void setFeeBeginTime(string $FeeBeginTime) 设置<p>开始使用时间：产品服务开始使用时间</p>
 * @method string getFeeEndTime() 获取<p>结束使用时间：产品服务结束使用时间</p>
 * @method void setFeeEndTime(string $FeeEndTime) 设置<p>结束使用时间：产品服务结束使用时间</p>
 * @method string getComponentCode() 获取<p>组件类型编码</p>
 * @method void setComponentCode(string $ComponentCode) 设置<p>组件类型编码</p>
 * @method string getComponentCodeName() 获取<p>组件类型：用户购买的产品或服务对应的组件大类</p>
 * @method void setComponentCodeName(string $ComponentCodeName) 设置<p>组件类型：用户购买的产品或服务对应的组件大类</p>
 * @method string getSinglePrice() 获取<p>组件刊例价：组件的官网原始单价（如客户享受一口价/合同价则默认不展示）</p>
 * @method void setSinglePrice(string $SinglePrice) 设置<p>组件刊例价：组件的官网原始单价（如客户享受一口价/合同价则默认不展示）</p>
 * @method string getContractPrice() 获取<p>组件单价：组件的折后单价，组件单价 = 刊例价 * 折扣</p>
 * @method void setContractPrice(string $ContractPrice) 设置<p>组件单价：组件的折后单价，组件单价 = 刊例价 * 折扣</p>
 * @method string getSinglePriceUnit() 获取<p>组件价格单位：组件价格的单位，单位构成：元/用量单位/时长单位</p>
 * @method void setSinglePriceUnit(string $SinglePriceUnit) 设置<p>组件价格单位：组件价格的单位，单位构成：元/用量单位/时长单位</p>
 * @method string getUsedAmount() 获取<p>组件用量：该组件实际结算用量，组件用量=组件原始用量-抵扣用量（含资源包）</p>
 * @method void setUsedAmount(string $UsedAmount) 设置<p>组件用量：该组件实际结算用量，组件用量=组件原始用量-抵扣用量（含资源包）</p>
 * @method string getUsedAmountUnit() 获取<p>组件用量单位：组件用量对应的单位</p>
 * @method void setUsedAmountUnit(string $UsedAmountUnit) 设置<p>组件用量单位：组件用量对应的单位</p>
 * @method string getTimeSpan() 获取<p>使用时长：资源使用的时长，组件用量=组件原始使用时长-抵扣时长（含资源包）</p>
 * @method void setTimeSpan(string $TimeSpan) 设置<p>使用时长：资源使用的时长，组件用量=组件原始使用时长-抵扣时长（含资源包）</p>
 * @method string getTimeUnit() 获取<p>时长单位：资源使用时长的单位</p>
 * @method void setTimeUnit(string $TimeUnit) 设置<p>时长单位：资源使用时长的单位</p>
 * @method string getReserveDetail() 获取<p>备注属性（实例配置）：其他备注信息，如预留实例的预留实例类型和交易类型、CCN 产品的两端地域信息</p>
 * @method void setReserveDetail(string $ReserveDetail) 设置<p>备注属性（实例配置）：其他备注信息，如预留实例的预留实例类型和交易类型、CCN 产品的两端地域信息</p>
 * @method string getSplitRatio() 获取<p>分拆项用量/时长占比：分拆项用量（时长）占比，分拆项用量（时长）/ 拆分前合计用量（时长）</p>
 * @method void setSplitRatio(string $SplitRatio) 设置<p>分拆项用量/时长占比：分拆项用量（时长）占比，分拆项用量（时长）/ 拆分前合计用量（时长）</p>
 * @method string getTotalCost() 获取<p>组件原价，单位为元</p><p>组件原价：原价 = 组件刊例价 * 组件用量 * 使用时长（如客户享受一口价/合同价则默认不展示，退费类场景也默认不展示），指定价模式，单位为元</p>
 * @method void setTotalCost(string $TotalCost) 设置<p>组件原价，单位为元</p><p>组件原价：原价 = 组件刊例价 * 组件用量 * 使用时长（如客户享受一口价/合同价则默认不展示，退费类场景也默认不展示），指定价模式，单位为元</p>
 * @method string getRITimeSpan() 获取<p>预留实例抵扣时长：本产品或服务使用预留实例抵扣的使用时长</p>
 * @method void setRITimeSpan(string $RITimeSpan) 设置<p>预留实例抵扣时长：本产品或服务使用预留实例抵扣的使用时长</p>
 * @method string getRICost() 获取<p>预留实例抵扣原价，单位为元</p><p>预留实例抵扣原价：本产品或服务使用预留实例抵扣的组件原价金额，单位为元</p>
 * @method void setRICost(string $RICost) 设置<p>预留实例抵扣原价，单位为元</p><p>预留实例抵扣原价：本产品或服务使用预留实例抵扣的组件原价金额，单位为元</p>
 * @method string getSPCost() 获取<p>节省计划抵扣原价，单位为元</p><p>节省计划抵扣原价：节省计划抵扣原价 = 节省计划包抵扣面值 / 节省计划抵扣率，单位为元</p>
 * @method void setSPCost(string $SPCost) 设置<p>节省计划抵扣原价，单位为元</p><p>节省计划抵扣原价：节省计划抵扣原价 = 节省计划包抵扣面值 / 节省计划抵扣率，单位为元</p>
 * @method string getDiscount() 获取<p>折扣率：本资源享受的折扣率（如客户享受一口价/合同价则默认不展示，退费场景也默认不展示）</p>
 * @method void setDiscount(string $Discount) 设置<p>折扣率：本资源享受的折扣率（如客户享受一口价/合同价则默认不展示，退费场景也默认不展示）</p>
 * @method string getBlendedDiscount() 获取<p>混合折扣率：综合各类折扣抵扣信息后的最终折扣率，混合折扣率=优惠后总价/原价</p>
 * @method void setBlendedDiscount(string $BlendedDiscount) 设置<p>混合折扣率：综合各类折扣抵扣信息后的最终折扣率，混合折扣率=优惠后总价/原价</p>
 * @method string getRealTotalCost() 获取<p>优惠后总价，单位为元</p><p>优惠后总价：优惠后总价 =（原价 - 预留实例抵扣原价 - 节省计划抵扣原价）* 折扣率，单位为元</p>
 * @method void setRealTotalCost(string $RealTotalCost) 设置<p>优惠后总价，单位为元</p><p>优惠后总价：优惠后总价 =（原价 - 预留实例抵扣原价 - 节省计划抵扣原价）* 折扣率，单位为元</p>
 * @method string getCashPayAmount() 获取<p>现金账户支出(元)：通过现金账户支付的金额</p>
 * @method void setCashPayAmount(string $CashPayAmount) 设置<p>现金账户支出(元)：通过现金账户支付的金额</p>
 * @method string getVoucherPayAmount() 获取<p>代金券支出(元)：使用各类优惠券（如代金券、现金券等）支付的金额</p>
 * @method void setVoucherPayAmount(string $VoucherPayAmount) 设置<p>代金券支出(元)：使用各类优惠券（如代金券、现金券等）支付的金额</p>
 * @method string getIncentivePayAmount() 获取<p>赠送账户支出(元)：使用赠送金支付的金额</p>
 * @method void setIncentivePayAmount(string $IncentivePayAmount) 设置<p>赠送账户支出(元)：使用赠送金支付的金额</p>
 * @method string getTransferPayAmount() 获取<p>分成账户支出(元)：通过分成金账户支付的金额</p>
 * @method void setTransferPayAmount(string $TransferPayAmount) 设置<p>分成账户支出(元)：通过分成金账户支付的金额</p>
 * @method array getTag() 获取<p>分账标签：资源绑定的标签</p>
 * @method void setTag(array $Tag) 设置<p>分账标签：资源绑定的标签</p>
 * @method string getRegionType() 获取<p>国内国际编码</p>
 * @method void setRegionType(string $RegionType) 设置<p>国内国际编码</p>
 * @method string getRegionTypeName() 获取<p>国内国际：资源所属区域类型（国内、国际）</p>
 * @method void setRegionTypeName(string $RegionTypeName) 设置<p>国内国际：资源所属区域类型（国内、国际）</p>
 * @method string getItemCode() 获取<p>组件名称编码</p>
 * @method void setItemCode(string $ItemCode) 设置<p>组件名称编码</p>
 * @method string getItemCodeName() 获取<p>组件名称：用户购买的产品或服务，所包含的具体组件</p>
 * @method void setItemCodeName(string $ItemCodeName) 设置<p>组件名称：用户购买的产品或服务，所包含的具体组件</p>
 * @method string getAssociatedOrder() 获取<p>关联单据ID：和本笔交易关联单据ID，如退费订单对应的原新购订单等</p>
 * @method void setAssociatedOrder(string $AssociatedOrder) 设置<p>关联单据ID：和本笔交易关联单据ID，如退费订单对应的原新购订单等</p>
 * @method array getPriceInfo() 获取<p>价格属性：该组件除单价、时长外的其他影响折扣定价的属性信息</p>
 * @method void setPriceInfo(array $PriceInfo) 设置<p>价格属性：该组件除单价、时长外的其他影响折扣定价的属性信息</p>
 * @method string getFormula() 获取<p>计算规则说明：特殊交易类型计费结算的详细计算说明，如退费及变配</p>
 * @method void setFormula(string $Formula) 设置<p>计算规则说明：特殊交易类型计费结算的详细计算说明，如退费及变配</p>
 * @method string getFormulaUrl() 获取<p>计费规则：各产品详细的计费规则官网说明链接</p>
 * @method void setFormulaUrl(string $FormulaUrl) 设置<p>计费规则：各产品详细的计费规则官网说明链接</p>
 * @method string getRealTotalMeasure() 获取<p>原始用量/时长：组件被资源包抵扣前的原始用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
 * @method void setRealTotalMeasure(string $RealTotalMeasure) 设置<p>原始用量/时长：组件被资源包抵扣前的原始用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
 * @method string getDeductedMeasure() 获取<p>抵扣用量/时长（含资源包）：组件被资源包抵扣的用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
 * @method void setDeductedMeasure(string $DeductedMeasure) 设置<p>抵扣用量/时长（含资源包）：组件被资源包抵扣的用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
 * @method string getComponentConfig() 获取<p>配置描述：资源配置规格信息</p>
 * @method void setComponentConfig(string $ComponentConfig) 设置<p>配置描述：资源配置规格信息</p>
 * @method integer getAllocationType() 获取<p>费用归集类型：费用来源类型，分摊、归集、未分配<br>0 - 分摊<br>1 - 归集<br>2 - 未分配</p>
 * @method void setAllocationType(integer $AllocationType) 设置<p>费用归集类型：费用来源类型，分摊、归集、未分配<br>0 - 分摊<br>1 - 归集<br>2 - 未分配</p>
 * @method string getDiscountObject() 获取<p>当前消费项的优惠对象，例如：官网折扣、用户折扣、活动折扣。</p>
 * @method void setDiscountObject(string $DiscountObject) 设置<p>当前消费项的优惠对象，例如：官网折扣、用户折扣、活动折扣。</p>
 * @method string getDiscountType() 获取<p>当前消费项的优惠类型，例如：折扣、合同价。</p>
 * @method void setDiscountType(string $DiscountType) 设置<p>当前消费项的优惠类型，例如：折扣、合同价。</p>
 * @method string getDiscountContent() 获取<p>对优惠类型的补充描述，例如：商务折扣8折，则优惠类型为“折扣”，优惠内容为“0.8”。</p>
 * @method void setDiscountContent(string $DiscountContent) 设置<p>对优惠类型的补充描述，例如：商务折扣8折，则优惠类型为“折扣”，优惠内容为“0.8”。</p>
 * @method string getSPDeduction() 获取<p>节省计划抵扣金额，单位为元</p><p>节省计划抵扣金额：本产品或服务使用节省计划包抵扣的面值金额，单位为元</p>
 * @method void setSPDeduction(string $SPDeduction) 设置<p>节省计划抵扣金额，单位为元</p><p>节省计划抵扣金额：本产品或服务使用节省计划包抵扣的面值金额，单位为元</p>
 * @method string getSPDeductionRate() 获取<p>节省计划抵扣率</p><p>节省计划抵扣率：节省计划包抵扣面值占节省计划抵扣组件原价的比例</p>
 * @method void setSPDeductionRate(string $SPDeductionRate) 设置<p>节省计划抵扣率</p><p>节省计划抵扣率：节省计划包抵扣面值占节省计划抵扣组件原价的比例</p>
 * @method string getBillMonth() 获取<p>账单月</p>
 * @method void setBillMonth(string $BillMonth) 设置<p>账单月</p>
 */
class AllocationDetail extends AbstractModel
{
    /**
     * @var string <p>分账单元唯一标识</p>
     */
    public $TreeNodeUniqKey;

    /**
     * @var string <p>分账单元名称</p>
     */
    public $TreeNodeUniqKeyName;

    /**
     * @var string <p>日期：结算日期</p>
     */
    public $BillDate;

    /**
     * @var string <p>支付者 UIN：支付者的账号 ID，账号 ID 是用户在腾讯云的唯一账号标识</p>
     */
    public $PayerUin;

    /**
     * @var string <p>使用者 UIN：实际使用资源的账号 ID</p>
     */
    public $OwnerUin;

    /**
     * @var string <p>操作者 UIN：操作者账号 ID（预付费资源下单或后付费操作开通资源账号的ID或者角色 ID）</p>
     */
    public $OperateUin;

    /**
     * @var string <p>产品编码</p>
     */
    public $BusinessCode;

    /**
     * @var string <p>产品名称：用户所采购的各类云产品</p>
     */
    public $BusinessCodeName;

    /**
     * @var string <p>计费模式编码</p>
     */
    public $PayMode;

    /**
     * @var string <p>计费模式：资源的计费模式，区分为包年包月和按量计费</p>
     */
    public $PayModeName;

    /**
     * @var integer <p>项目ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>项目名称：资源归属的项目，用户在控制台给资源自主分配项目，未分配则是默认项目</p>
     */
    public $ProjectName;

    /**
     * @var integer <p>地域ID</p>
     */
    public $RegionId;

    /**
     * @var string <p>地域名称：资源所属地域</p>
     */
    public $RegionName;

    /**
     * @var integer <p>可用区ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>可用区：资源所属可用区</p>
     */
    public $ZoneName;

    /**
     * @var string <p>资源ID：不同产品因资源形态不同，资源内容不完全相同，如云服务器 CVM 为对应的实例 ID； 若该产品被分拆，则展示产品分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
     */
    public $ResourceId;

    /**
     * @var string <p>实例名称：用户在控制台为资源设置的名称，如未设置默认为空；若该产品被分拆，则展示分拆产品分拆后的分拆项资源别名</p>
     */
    public $ResourceName;

    /**
     * @var string <p>实例类型编码</p>
     */
    public $InstanceType;

    /**
     * @var string <p>实例类型：购买的产品服务对应的实例类型，包括资源包、RI、SP、竞价实例。常规实例默认展示“-”</p>
     */
    public $InstanceTypeName;

    /**
     * @var string <p>分拆项 ID：涉及分拆产品的分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @deprecated
     */
    public $SplitItemId;

    /**
     * @var string <p>分拆项名称：涉及分拆产品的分拆后的分拆项</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @deprecated
     */
    public $SplitItemName;

    /**
     * @var string <p>子产品编码</p>
     */
    public $ProductCode;

    /**
     * @var string <p>子产品名称：用户采购的具体产品细分类型</p>
     */
    public $ProductCodeName;

    /**
     * @var string <p>交易类型编码</p>
     */
    public $ActionType;

    /**
     * @var string <p>交易类型：明细交易类型</p>
     */
    public $ActionTypeName;

    /**
     * @var string <p>订单 ID：包年包月计费模式下订购的订单号</p>
     */
    public $OrderId;

    /**
     * @var string <p>交易 ID：结算扣费单号</p>
     */
    public $BillId;

    /**
     * @var string <p>扣费时间：结算扣费时间</p>
     */
    public $PayTime;

    /**
     * @var string <p>开始使用时间：产品服务开始使用时间</p>
     */
    public $FeeBeginTime;

    /**
     * @var string <p>结束使用时间：产品服务结束使用时间</p>
     */
    public $FeeEndTime;

    /**
     * @var string <p>组件类型编码</p>
     */
    public $ComponentCode;

    /**
     * @var string <p>组件类型：用户购买的产品或服务对应的组件大类</p>
     */
    public $ComponentCodeName;

    /**
     * @var string <p>组件刊例价：组件的官网原始单价（如客户享受一口价/合同价则默认不展示）</p>
     */
    public $SinglePrice;

    /**
     * @var string <p>组件单价：组件的折后单价，组件单价 = 刊例价 * 折扣</p>
     */
    public $ContractPrice;

    /**
     * @var string <p>组件价格单位：组件价格的单位，单位构成：元/用量单位/时长单位</p>
     */
    public $SinglePriceUnit;

    /**
     * @var string <p>组件用量：该组件实际结算用量，组件用量=组件原始用量-抵扣用量（含资源包）</p>
     */
    public $UsedAmount;

    /**
     * @var string <p>组件用量单位：组件用量对应的单位</p>
     */
    public $UsedAmountUnit;

    /**
     * @var string <p>使用时长：资源使用的时长，组件用量=组件原始使用时长-抵扣时长（含资源包）</p>
     */
    public $TimeSpan;

    /**
     * @var string <p>时长单位：资源使用时长的单位</p>
     */
    public $TimeUnit;

    /**
     * @var string <p>备注属性（实例配置）：其他备注信息，如预留实例的预留实例类型和交易类型、CCN 产品的两端地域信息</p>
     */
    public $ReserveDetail;

    /**
     * @var string <p>分拆项用量/时长占比：分拆项用量（时长）占比，分拆项用量（时长）/ 拆分前合计用量（时长）</p>
     */
    public $SplitRatio;

    /**
     * @var string <p>组件原价，单位为元</p><p>组件原价：原价 = 组件刊例价 * 组件用量 * 使用时长（如客户享受一口价/合同价则默认不展示，退费类场景也默认不展示），指定价模式，单位为元</p>
     */
    public $TotalCost;

    /**
     * @var string <p>预留实例抵扣时长：本产品或服务使用预留实例抵扣的使用时长</p>
     */
    public $RITimeSpan;

    /**
     * @var string <p>预留实例抵扣原价，单位为元</p><p>预留实例抵扣原价：本产品或服务使用预留实例抵扣的组件原价金额，单位为元</p>
     */
    public $RICost;

    /**
     * @var string <p>节省计划抵扣原价，单位为元</p><p>节省计划抵扣原价：节省计划抵扣原价 = 节省计划包抵扣面值 / 节省计划抵扣率，单位为元</p>
     */
    public $SPCost;

    /**
     * @var string <p>折扣率：本资源享受的折扣率（如客户享受一口价/合同价则默认不展示，退费场景也默认不展示）</p>
     */
    public $Discount;

    /**
     * @var string <p>混合折扣率：综合各类折扣抵扣信息后的最终折扣率，混合折扣率=优惠后总价/原价</p>
     */
    public $BlendedDiscount;

    /**
     * @var string <p>优惠后总价，单位为元</p><p>优惠后总价：优惠后总价 =（原价 - 预留实例抵扣原价 - 节省计划抵扣原价）* 折扣率，单位为元</p>
     */
    public $RealTotalCost;

    /**
     * @var string <p>现金账户支出(元)：通过现金账户支付的金额</p>
     */
    public $CashPayAmount;

    /**
     * @var string <p>代金券支出(元)：使用各类优惠券（如代金券、现金券等）支付的金额</p>
     */
    public $VoucherPayAmount;

    /**
     * @var string <p>赠送账户支出(元)：使用赠送金支付的金额</p>
     */
    public $IncentivePayAmount;

    /**
     * @var string <p>分成账户支出(元)：通过分成金账户支付的金额</p>
     */
    public $TransferPayAmount;

    /**
     * @var array <p>分账标签：资源绑定的标签</p>
     */
    public $Tag;

    /**
     * @var string <p>国内国际编码</p>
     */
    public $RegionType;

    /**
     * @var string <p>国内国际：资源所属区域类型（国内、国际）</p>
     */
    public $RegionTypeName;

    /**
     * @var string <p>组件名称编码</p>
     */
    public $ItemCode;

    /**
     * @var string <p>组件名称：用户购买的产品或服务，所包含的具体组件</p>
     */
    public $ItemCodeName;

    /**
     * @var string <p>关联单据ID：和本笔交易关联单据ID，如退费订单对应的原新购订单等</p>
     */
    public $AssociatedOrder;

    /**
     * @var array <p>价格属性：该组件除单价、时长外的其他影响折扣定价的属性信息</p>
     */
    public $PriceInfo;

    /**
     * @var string <p>计算规则说明：特殊交易类型计费结算的详细计算说明，如退费及变配</p>
     */
    public $Formula;

    /**
     * @var string <p>计费规则：各产品详细的计费规则官网说明链接</p>
     */
    public $FormulaUrl;

    /**
     * @var string <p>原始用量/时长：组件被资源包抵扣前的原始用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
     */
    public $RealTotalMeasure;

    /**
     * @var string <p>抵扣用量/时长（含资源包）：组件被资源包抵扣的用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
     */
    public $DeductedMeasure;

    /**
     * @var string <p>配置描述：资源配置规格信息</p>
     */
    public $ComponentConfig;

    /**
     * @var integer <p>费用归集类型：费用来源类型，分摊、归集、未分配<br>0 - 分摊<br>1 - 归集<br>2 - 未分配</p>
     */
    public $AllocationType;

    /**
     * @var string <p>当前消费项的优惠对象，例如：官网折扣、用户折扣、活动折扣。</p>
     */
    public $DiscountObject;

    /**
     * @var string <p>当前消费项的优惠类型，例如：折扣、合同价。</p>
     */
    public $DiscountType;

    /**
     * @var string <p>对优惠类型的补充描述，例如：商务折扣8折，则优惠类型为“折扣”，优惠内容为“0.8”。</p>
     */
    public $DiscountContent;

    /**
     * @var string <p>节省计划抵扣金额，单位为元</p><p>节省计划抵扣金额：本产品或服务使用节省计划包抵扣的面值金额，单位为元</p>
     */
    public $SPDeduction;

    /**
     * @var string <p>节省计划抵扣率</p><p>节省计划抵扣率：节省计划包抵扣面值占节省计划抵扣组件原价的比例</p>
     */
    public $SPDeductionRate;

    /**
     * @var string <p>账单月</p>
     */
    public $BillMonth;

    /**
     * @param string $TreeNodeUniqKey <p>分账单元唯一标识</p>
     * @param string $TreeNodeUniqKeyName <p>分账单元名称</p>
     * @param string $BillDate <p>日期：结算日期</p>
     * @param string $PayerUin <p>支付者 UIN：支付者的账号 ID，账号 ID 是用户在腾讯云的唯一账号标识</p>
     * @param string $OwnerUin <p>使用者 UIN：实际使用资源的账号 ID</p>
     * @param string $OperateUin <p>操作者 UIN：操作者账号 ID（预付费资源下单或后付费操作开通资源账号的ID或者角色 ID）</p>
     * @param string $BusinessCode <p>产品编码</p>
     * @param string $BusinessCodeName <p>产品名称：用户所采购的各类云产品</p>
     * @param string $PayMode <p>计费模式编码</p>
     * @param string $PayModeName <p>计费模式：资源的计费模式，区分为包年包月和按量计费</p>
     * @param integer $ProjectId <p>项目ID</p>
     * @param string $ProjectName <p>项目名称：资源归属的项目，用户在控制台给资源自主分配项目，未分配则是默认项目</p>
     * @param integer $RegionId <p>地域ID</p>
     * @param string $RegionName <p>地域名称：资源所属地域</p>
     * @param integer $ZoneId <p>可用区ID</p>
     * @param string $ZoneName <p>可用区：资源所属可用区</p>
     * @param string $ResourceId <p>资源ID：不同产品因资源形态不同，资源内容不完全相同，如云服务器 CVM 为对应的实例 ID； 若该产品被分拆，则展示产品分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
     * @param string $ResourceName <p>实例名称：用户在控制台为资源设置的名称，如未设置默认为空；若该产品被分拆，则展示分拆产品分拆后的分拆项资源别名</p>
     * @param string $InstanceType <p>实例类型编码</p>
     * @param string $InstanceTypeName <p>实例类型：购买的产品服务对应的实例类型，包括资源包、RI、SP、竞价实例。常规实例默认展示“-”</p>
     * @param string $SplitItemId <p>分拆项 ID：涉及分拆产品的分拆后的分拆项 ID，如 COS 桶 ID，CDN 域名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SplitItemName <p>分拆项名称：涉及分拆产品的分拆后的分拆项</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProductCode <p>子产品编码</p>
     * @param string $ProductCodeName <p>子产品名称：用户采购的具体产品细分类型</p>
     * @param string $ActionType <p>交易类型编码</p>
     * @param string $ActionTypeName <p>交易类型：明细交易类型</p>
     * @param string $OrderId <p>订单 ID：包年包月计费模式下订购的订单号</p>
     * @param string $BillId <p>交易 ID：结算扣费单号</p>
     * @param string $PayTime <p>扣费时间：结算扣费时间</p>
     * @param string $FeeBeginTime <p>开始使用时间：产品服务开始使用时间</p>
     * @param string $FeeEndTime <p>结束使用时间：产品服务结束使用时间</p>
     * @param string $ComponentCode <p>组件类型编码</p>
     * @param string $ComponentCodeName <p>组件类型：用户购买的产品或服务对应的组件大类</p>
     * @param string $SinglePrice <p>组件刊例价：组件的官网原始单价（如客户享受一口价/合同价则默认不展示）</p>
     * @param string $ContractPrice <p>组件单价：组件的折后单价，组件单价 = 刊例价 * 折扣</p>
     * @param string $SinglePriceUnit <p>组件价格单位：组件价格的单位，单位构成：元/用量单位/时长单位</p>
     * @param string $UsedAmount <p>组件用量：该组件实际结算用量，组件用量=组件原始用量-抵扣用量（含资源包）</p>
     * @param string $UsedAmountUnit <p>组件用量单位：组件用量对应的单位</p>
     * @param string $TimeSpan <p>使用时长：资源使用的时长，组件用量=组件原始使用时长-抵扣时长（含资源包）</p>
     * @param string $TimeUnit <p>时长单位：资源使用时长的单位</p>
     * @param string $ReserveDetail <p>备注属性（实例配置）：其他备注信息，如预留实例的预留实例类型和交易类型、CCN 产品的两端地域信息</p>
     * @param string $SplitRatio <p>分拆项用量/时长占比：分拆项用量（时长）占比，分拆项用量（时长）/ 拆分前合计用量（时长）</p>
     * @param string $TotalCost <p>组件原价，单位为元</p><p>组件原价：原价 = 组件刊例价 * 组件用量 * 使用时长（如客户享受一口价/合同价则默认不展示，退费类场景也默认不展示），指定价模式，单位为元</p>
     * @param string $RITimeSpan <p>预留实例抵扣时长：本产品或服务使用预留实例抵扣的使用时长</p>
     * @param string $RICost <p>预留实例抵扣原价，单位为元</p><p>预留实例抵扣原价：本产品或服务使用预留实例抵扣的组件原价金额，单位为元</p>
     * @param string $SPCost <p>节省计划抵扣原价，单位为元</p><p>节省计划抵扣原价：节省计划抵扣原价 = 节省计划包抵扣面值 / 节省计划抵扣率，单位为元</p>
     * @param string $Discount <p>折扣率：本资源享受的折扣率（如客户享受一口价/合同价则默认不展示，退费场景也默认不展示）</p>
     * @param string $BlendedDiscount <p>混合折扣率：综合各类折扣抵扣信息后的最终折扣率，混合折扣率=优惠后总价/原价</p>
     * @param string $RealTotalCost <p>优惠后总价，单位为元</p><p>优惠后总价：优惠后总价 =（原价 - 预留实例抵扣原价 - 节省计划抵扣原价）* 折扣率，单位为元</p>
     * @param string $CashPayAmount <p>现金账户支出(元)：通过现金账户支付的金额</p>
     * @param string $VoucherPayAmount <p>代金券支出(元)：使用各类优惠券（如代金券、现金券等）支付的金额</p>
     * @param string $IncentivePayAmount <p>赠送账户支出(元)：使用赠送金支付的金额</p>
     * @param string $TransferPayAmount <p>分成账户支出(元)：通过分成金账户支付的金额</p>
     * @param array $Tag <p>分账标签：资源绑定的标签</p>
     * @param string $RegionType <p>国内国际编码</p>
     * @param string $RegionTypeName <p>国内国际：资源所属区域类型（国内、国际）</p>
     * @param string $ItemCode <p>组件名称编码</p>
     * @param string $ItemCodeName <p>组件名称：用户购买的产品或服务，所包含的具体组件</p>
     * @param string $AssociatedOrder <p>关联单据ID：和本笔交易关联单据ID，如退费订单对应的原新购订单等</p>
     * @param array $PriceInfo <p>价格属性：该组件除单价、时长外的其他影响折扣定价的属性信息</p>
     * @param string $Formula <p>计算规则说明：特殊交易类型计费结算的详细计算说明，如退费及变配</p>
     * @param string $FormulaUrl <p>计费规则：各产品详细的计费规则官网说明链接</p>
     * @param string $RealTotalMeasure <p>原始用量/时长：组件被资源包抵扣前的原始用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
     * @param string $DeductedMeasure <p>抵扣用量/时长（含资源包）：组件被资源包抵扣的用量<br>（目前仅实时音视频、弹性微服务、云呼叫中心及专属可用区产品支持该信息外显，其他产品尚在接入中）</p>
     * @param string $ComponentConfig <p>配置描述：资源配置规格信息</p>
     * @param integer $AllocationType <p>费用归集类型：费用来源类型，分摊、归集、未分配<br>0 - 分摊<br>1 - 归集<br>2 - 未分配</p>
     * @param string $DiscountObject <p>当前消费项的优惠对象，例如：官网折扣、用户折扣、活动折扣。</p>
     * @param string $DiscountType <p>当前消费项的优惠类型，例如：折扣、合同价。</p>
     * @param string $DiscountContent <p>对优惠类型的补充描述，例如：商务折扣8折，则优惠类型为“折扣”，优惠内容为“0.8”。</p>
     * @param string $SPDeduction <p>节省计划抵扣金额，单位为元</p><p>节省计划抵扣金额：本产品或服务使用节省计划包抵扣的面值金额，单位为元</p>
     * @param string $SPDeductionRate <p>节省计划抵扣率</p><p>节省计划抵扣率：节省计划包抵扣面值占节省计划抵扣组件原价的比例</p>
     * @param string $BillMonth <p>账单月</p>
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
        if (array_key_exists("TreeNodeUniqKey",$param) and $param["TreeNodeUniqKey"] !== null) {
            $this->TreeNodeUniqKey = $param["TreeNodeUniqKey"];
        }

        if (array_key_exists("TreeNodeUniqKeyName",$param) and $param["TreeNodeUniqKeyName"] !== null) {
            $this->TreeNodeUniqKeyName = $param["TreeNodeUniqKeyName"];
        }

        if (array_key_exists("BillDate",$param) and $param["BillDate"] !== null) {
            $this->BillDate = $param["BillDate"];
        }

        if (array_key_exists("PayerUin",$param) and $param["PayerUin"] !== null) {
            $this->PayerUin = $param["PayerUin"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OperateUin",$param) and $param["OperateUin"] !== null) {
            $this->OperateUin = $param["OperateUin"];
        }

        if (array_key_exists("BusinessCode",$param) and $param["BusinessCode"] !== null) {
            $this->BusinessCode = $param["BusinessCode"];
        }

        if (array_key_exists("BusinessCodeName",$param) and $param["BusinessCodeName"] !== null) {
            $this->BusinessCodeName = $param["BusinessCodeName"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("PayModeName",$param) and $param["PayModeName"] !== null) {
            $this->PayModeName = $param["PayModeName"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("ProjectName",$param) and $param["ProjectName"] !== null) {
            $this->ProjectName = $param["ProjectName"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }

        if (array_key_exists("RegionName",$param) and $param["RegionName"] !== null) {
            $this->RegionName = $param["RegionName"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ZoneName",$param) and $param["ZoneName"] !== null) {
            $this->ZoneName = $param["ZoneName"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceTypeName",$param) and $param["InstanceTypeName"] !== null) {
            $this->InstanceTypeName = $param["InstanceTypeName"];
        }

        if (array_key_exists("SplitItemId",$param) and $param["SplitItemId"] !== null) {
            $this->SplitItemId = $param["SplitItemId"];
        }

        if (array_key_exists("SplitItemName",$param) and $param["SplitItemName"] !== null) {
            $this->SplitItemName = $param["SplitItemName"];
        }

        if (array_key_exists("ProductCode",$param) and $param["ProductCode"] !== null) {
            $this->ProductCode = $param["ProductCode"];
        }

        if (array_key_exists("ProductCodeName",$param) and $param["ProductCodeName"] !== null) {
            $this->ProductCodeName = $param["ProductCodeName"];
        }

        if (array_key_exists("ActionType",$param) and $param["ActionType"] !== null) {
            $this->ActionType = $param["ActionType"];
        }

        if (array_key_exists("ActionTypeName",$param) and $param["ActionTypeName"] !== null) {
            $this->ActionTypeName = $param["ActionTypeName"];
        }

        if (array_key_exists("OrderId",$param) and $param["OrderId"] !== null) {
            $this->OrderId = $param["OrderId"];
        }

        if (array_key_exists("BillId",$param) and $param["BillId"] !== null) {
            $this->BillId = $param["BillId"];
        }

        if (array_key_exists("PayTime",$param) and $param["PayTime"] !== null) {
            $this->PayTime = $param["PayTime"];
        }

        if (array_key_exists("FeeBeginTime",$param) and $param["FeeBeginTime"] !== null) {
            $this->FeeBeginTime = $param["FeeBeginTime"];
        }

        if (array_key_exists("FeeEndTime",$param) and $param["FeeEndTime"] !== null) {
            $this->FeeEndTime = $param["FeeEndTime"];
        }

        if (array_key_exists("ComponentCode",$param) and $param["ComponentCode"] !== null) {
            $this->ComponentCode = $param["ComponentCode"];
        }

        if (array_key_exists("ComponentCodeName",$param) and $param["ComponentCodeName"] !== null) {
            $this->ComponentCodeName = $param["ComponentCodeName"];
        }

        if (array_key_exists("SinglePrice",$param) and $param["SinglePrice"] !== null) {
            $this->SinglePrice = $param["SinglePrice"];
        }

        if (array_key_exists("ContractPrice",$param) and $param["ContractPrice"] !== null) {
            $this->ContractPrice = $param["ContractPrice"];
        }

        if (array_key_exists("SinglePriceUnit",$param) and $param["SinglePriceUnit"] !== null) {
            $this->SinglePriceUnit = $param["SinglePriceUnit"];
        }

        if (array_key_exists("UsedAmount",$param) and $param["UsedAmount"] !== null) {
            $this->UsedAmount = $param["UsedAmount"];
        }

        if (array_key_exists("UsedAmountUnit",$param) and $param["UsedAmountUnit"] !== null) {
            $this->UsedAmountUnit = $param["UsedAmountUnit"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("TimeUnit",$param) and $param["TimeUnit"] !== null) {
            $this->TimeUnit = $param["TimeUnit"];
        }

        if (array_key_exists("ReserveDetail",$param) and $param["ReserveDetail"] !== null) {
            $this->ReserveDetail = $param["ReserveDetail"];
        }

        if (array_key_exists("SplitRatio",$param) and $param["SplitRatio"] !== null) {
            $this->SplitRatio = $param["SplitRatio"];
        }

        if (array_key_exists("TotalCost",$param) and $param["TotalCost"] !== null) {
            $this->TotalCost = $param["TotalCost"];
        }

        if (array_key_exists("RITimeSpan",$param) and $param["RITimeSpan"] !== null) {
            $this->RITimeSpan = $param["RITimeSpan"];
        }

        if (array_key_exists("RICost",$param) and $param["RICost"] !== null) {
            $this->RICost = $param["RICost"];
        }

        if (array_key_exists("SPCost",$param) and $param["SPCost"] !== null) {
            $this->SPCost = $param["SPCost"];
        }

        if (array_key_exists("Discount",$param) and $param["Discount"] !== null) {
            $this->Discount = $param["Discount"];
        }

        if (array_key_exists("BlendedDiscount",$param) and $param["BlendedDiscount"] !== null) {
            $this->BlendedDiscount = $param["BlendedDiscount"];
        }

        if (array_key_exists("RealTotalCost",$param) and $param["RealTotalCost"] !== null) {
            $this->RealTotalCost = $param["RealTotalCost"];
        }

        if (array_key_exists("CashPayAmount",$param) and $param["CashPayAmount"] !== null) {
            $this->CashPayAmount = $param["CashPayAmount"];
        }

        if (array_key_exists("VoucherPayAmount",$param) and $param["VoucherPayAmount"] !== null) {
            $this->VoucherPayAmount = $param["VoucherPayAmount"];
        }

        if (array_key_exists("IncentivePayAmount",$param) and $param["IncentivePayAmount"] !== null) {
            $this->IncentivePayAmount = $param["IncentivePayAmount"];
        }

        if (array_key_exists("TransferPayAmount",$param) and $param["TransferPayAmount"] !== null) {
            $this->TransferPayAmount = $param["TransferPayAmount"];
        }

        if (array_key_exists("Tag",$param) and $param["Tag"] !== null) {
            $this->Tag = [];
            foreach ($param["Tag"] as $key => $value){
                $obj = new BillTag();
                $obj->deserialize($value);
                array_push($this->Tag, $obj);
            }
        }

        if (array_key_exists("RegionType",$param) and $param["RegionType"] !== null) {
            $this->RegionType = $param["RegionType"];
        }

        if (array_key_exists("RegionTypeName",$param) and $param["RegionTypeName"] !== null) {
            $this->RegionTypeName = $param["RegionTypeName"];
        }

        if (array_key_exists("ItemCode",$param) and $param["ItemCode"] !== null) {
            $this->ItemCode = $param["ItemCode"];
        }

        if (array_key_exists("ItemCodeName",$param) and $param["ItemCodeName"] !== null) {
            $this->ItemCodeName = $param["ItemCodeName"];
        }

        if (array_key_exists("AssociatedOrder",$param) and $param["AssociatedOrder"] !== null) {
            $this->AssociatedOrder = $param["AssociatedOrder"];
        }

        if (array_key_exists("PriceInfo",$param) and $param["PriceInfo"] !== null) {
            $this->PriceInfo = $param["PriceInfo"];
        }

        if (array_key_exists("Formula",$param) and $param["Formula"] !== null) {
            $this->Formula = $param["Formula"];
        }

        if (array_key_exists("FormulaUrl",$param) and $param["FormulaUrl"] !== null) {
            $this->FormulaUrl = $param["FormulaUrl"];
        }

        if (array_key_exists("RealTotalMeasure",$param) and $param["RealTotalMeasure"] !== null) {
            $this->RealTotalMeasure = $param["RealTotalMeasure"];
        }

        if (array_key_exists("DeductedMeasure",$param) and $param["DeductedMeasure"] !== null) {
            $this->DeductedMeasure = $param["DeductedMeasure"];
        }

        if (array_key_exists("ComponentConfig",$param) and $param["ComponentConfig"] !== null) {
            $this->ComponentConfig = $param["ComponentConfig"];
        }

        if (array_key_exists("AllocationType",$param) and $param["AllocationType"] !== null) {
            $this->AllocationType = $param["AllocationType"];
        }

        if (array_key_exists("DiscountObject",$param) and $param["DiscountObject"] !== null) {
            $this->DiscountObject = $param["DiscountObject"];
        }

        if (array_key_exists("DiscountType",$param) and $param["DiscountType"] !== null) {
            $this->DiscountType = $param["DiscountType"];
        }

        if (array_key_exists("DiscountContent",$param) and $param["DiscountContent"] !== null) {
            $this->DiscountContent = $param["DiscountContent"];
        }

        if (array_key_exists("SPDeduction",$param) and $param["SPDeduction"] !== null) {
            $this->SPDeduction = $param["SPDeduction"];
        }

        if (array_key_exists("SPDeductionRate",$param) and $param["SPDeductionRate"] !== null) {
            $this->SPDeductionRate = $param["SPDeductionRate"];
        }

        if (array_key_exists("BillMonth",$param) and $param["BillMonth"] !== null) {
            $this->BillMonth = $param["BillMonth"];
        }
    }
}
