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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeTokenPlan返回参数结构体
 *
 * @method string getTeamId() 获取<p>套餐 ID。</p>
 * @method void setTeamId(string $TeamId) 设置<p>套餐 ID。</p>
 * @method string getName() 获取<p>套餐名称。</p>
 * @method void setName(string $Name) 设置<p>套餐名称。</p>
 * @method string getAppId() 获取<p>主账号 APP ID。</p>
 * @method void setAppId(string $AppId) 设置<p>主账号 APP ID。</p>
 * @method string getUin() 获取<p>主账号 UIN。</p>
 * @method void setUin(string $Uin) 设置<p>主账号 UIN。</p>
 * @method string getStatus() 获取<p>状态。取值：enable（启用）、disable（停用）。</p>
 * @method void setStatus(string $Status) 设置<p>状态。取值：enable（启用）、disable（停用）。</p>
 * @method string getStopReason() 获取<p>关停原因。取值：取值：NORMAL（套餐正常）、ISOLATED（隔离/欠费）、FROZEN（冻结）、EXHAUSTED（额度耗尽）、DESTROYED（已销毁）。</p>
 * @method void setStopReason(string $StopReason) 设置<p>关停原因。取值：取值：NORMAL（套餐正常）、ISOLATED（隔离/欠费）、FROZEN（冻结）、EXHAUSTED（额度耗尽）、DESTROYED（已销毁）。</p>
 * @method integer getApiKeyMax() 获取<p>可创建APIKey 上限。</p>
 * @method void setApiKeyMax(integer $ApiKeyMax) 设置<p>可创建APIKey 上限。</p>
 * @method string getPrepayResourceID() 获取<p>云计费预付费资源包 ID。</p>
 * @method void setPrepayResourceID(string $PrepayResourceID) 设置<p>云计费预付费资源包 ID。</p>
 * @method string getCreator() 获取<p>创建人，子账号创建的套餐将展示子账号UIN。</p>
 * @method void setCreator(string $Creator) 设置<p>创建人，子账号创建的套餐将展示子账号UIN。</p>
 * @method string getCreatedAt() 获取<p>创建时间。</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间。</p>
 * @method string getUpdatedAt() 获取<p>更新时间。</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>更新时间。</p>
 * @method TokenPlanPackageInfo getPackageInfo() 获取<p>套餐包基本信息</p>
 * @method void setPackageInfo(TokenPlanPackageInfo $PackageInfo) 设置<p>套餐包基本信息</p>
 * @method integer getAutoRenewFlag() 获取<p>自动续费标识。取值：0（手动续费）、1（自动续费）、2（明确不自动续费）。未绑定预付费资源时不返回。</p>
 * @method void setAutoRenewFlag(integer $AutoRenewFlag) 设置<p>自动续费标识。取值：0（手动续费）、1（自动续费）、2（明确不自动续费）。未绑定预付费资源时不返回。</p>
 * @method TokenPlanDowngradeSpec getDowngradeSpec() 获取<p>降配预检信息</p>
 * @method void setDowngradeSpec(TokenPlanDowngradeSpec $DowngradeSpec) 设置<p>降配预检信息</p>
 * @method integer getApiKeyCount() 获取<p>当前已创建的 API Key 数量</p>
 * @method void setApiKeyCount(integer $ApiKeyCount) 设置<p>当前已创建的 API Key 数量</p>
 * @method TokenSummary getTokenSummary() 获取<p>当前周期 Token 用量明细</p>
 * @method void setTokenSummary(TokenSummary $TokenSummary) 设置<p>当前周期 Token 用量明细</p>
 * @method string getProductType() 获取<p>套餐类型。取值：enterprise（企业版专业套餐）、enterprise-auto（企业版轻享套餐）</p>
 * @method void setProductType(string $ProductType) 设置<p>套餐类型。取值：enterprise（企业版专业套餐）、enterprise-auto（企业版轻享套餐）</p>
 * @method string getSpecRuleStatus() 获取<p>套餐规格规则状态。取值：locked（已锁定，用 SpecChargeMin／SpecChargeStep 选档）、legacy（未记录规则，沿用账号配置）、error（读取失败，不得回退账号配置）。</p><p>枚举值：</p><ul><li>locked： 已锁定，用 SpecChargeMin／SpecChargeStep 选档</li><li>legacy： 未记录规则，沿用账号配置</li><li>error： 读取失败，不得回退账号配置</li></ul>
 * @method void setSpecRuleStatus(string $SpecRuleStatus) 设置<p>套餐规格规则状态。取值：locked（已锁定，用 SpecChargeMin／SpecChargeStep 选档）、legacy（未记录规则，沿用账号配置）、error（读取失败，不得回退账号配置）。</p><p>枚举值：</p><ul><li>locked： 已锁定，用 SpecChargeMin／SpecChargeStep 选档</li><li>legacy： 未记录规则，沿用账号配置</li><li>error： 读取失败，不得回退账号配置</li></ul>
 * @method integer getSpecChargeMin() 获取<p>套餐购买时可锁定的最低规格，即该套餐可购买的最低积分额度。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
 * @method void setSpecChargeMin(integer $SpecChargeMin) 设置<p>套餐购买时可锁定的最低规格，即该套餐可购买的最低积分额度。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
 * @method integer getSpecChargeStep() 获取<p>套餐购买时刻锁定的递增步长，即相邻两个合法档位之间的积分差值。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
 * @method void setSpecChargeStep(integer $SpecChargeStep) 设置<p>套餐购买时刻锁定的递增步长，即相邻两个合法档位之间的积分差值。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeTokenPlanResponse extends AbstractModel
{
    /**
     * @var string <p>套餐 ID。</p>
     */
    public $TeamId;

    /**
     * @var string <p>套餐名称。</p>
     */
    public $Name;

    /**
     * @var string <p>主账号 APP ID。</p>
     */
    public $AppId;

    /**
     * @var string <p>主账号 UIN。</p>
     */
    public $Uin;

    /**
     * @var string <p>状态。取值：enable（启用）、disable（停用）。</p>
     */
    public $Status;

    /**
     * @var string <p>关停原因。取值：取值：NORMAL（套餐正常）、ISOLATED（隔离/欠费）、FROZEN（冻结）、EXHAUSTED（额度耗尽）、DESTROYED（已销毁）。</p>
     */
    public $StopReason;

    /**
     * @var integer <p>可创建APIKey 上限。</p>
     */
    public $ApiKeyMax;

    /**
     * @var string <p>云计费预付费资源包 ID。</p>
     */
    public $PrepayResourceID;

    /**
     * @var string <p>创建人，子账号创建的套餐将展示子账号UIN。</p>
     */
    public $Creator;

    /**
     * @var string <p>创建时间。</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>更新时间。</p>
     */
    public $UpdatedAt;

    /**
     * @var TokenPlanPackageInfo <p>套餐包基本信息</p>
     */
    public $PackageInfo;

    /**
     * @var integer <p>自动续费标识。取值：0（手动续费）、1（自动续费）、2（明确不自动续费）。未绑定预付费资源时不返回。</p>
     */
    public $AutoRenewFlag;

    /**
     * @var TokenPlanDowngradeSpec <p>降配预检信息</p>
     */
    public $DowngradeSpec;

    /**
     * @var integer <p>当前已创建的 API Key 数量</p>
     */
    public $ApiKeyCount;

    /**
     * @var TokenSummary <p>当前周期 Token 用量明细</p>
     */
    public $TokenSummary;

    /**
     * @var string <p>套餐类型。取值：enterprise（企业版专业套餐）、enterprise-auto（企业版轻享套餐）</p>
     */
    public $ProductType;

    /**
     * @var string <p>套餐规格规则状态。取值：locked（已锁定，用 SpecChargeMin／SpecChargeStep 选档）、legacy（未记录规则，沿用账号配置）、error（读取失败，不得回退账号配置）。</p><p>枚举值：</p><ul><li>locked： 已锁定，用 SpecChargeMin／SpecChargeStep 选档</li><li>legacy： 未记录规则，沿用账号配置</li><li>error： 读取失败，不得回退账号配置</li></ul>
     */
    public $SpecRuleStatus;

    /**
     * @var integer <p>套餐购买时可锁定的最低规格，即该套餐可购买的最低积分额度。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
     */
    public $SpecChargeMin;

    /**
     * @var integer <p>套餐购买时刻锁定的递增步长，即相邻两个合法档位之间的积分差值。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
     */
    public $SpecChargeStep;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $TeamId <p>套餐 ID。</p>
     * @param string $Name <p>套餐名称。</p>
     * @param string $AppId <p>主账号 APP ID。</p>
     * @param string $Uin <p>主账号 UIN。</p>
     * @param string $Status <p>状态。取值：enable（启用）、disable（停用）。</p>
     * @param string $StopReason <p>关停原因。取值：取值：NORMAL（套餐正常）、ISOLATED（隔离/欠费）、FROZEN（冻结）、EXHAUSTED（额度耗尽）、DESTROYED（已销毁）。</p>
     * @param integer $ApiKeyMax <p>可创建APIKey 上限。</p>
     * @param string $PrepayResourceID <p>云计费预付费资源包 ID。</p>
     * @param string $Creator <p>创建人，子账号创建的套餐将展示子账号UIN。</p>
     * @param string $CreatedAt <p>创建时间。</p>
     * @param string $UpdatedAt <p>更新时间。</p>
     * @param TokenPlanPackageInfo $PackageInfo <p>套餐包基本信息</p>
     * @param integer $AutoRenewFlag <p>自动续费标识。取值：0（手动续费）、1（自动续费）、2（明确不自动续费）。未绑定预付费资源时不返回。</p>
     * @param TokenPlanDowngradeSpec $DowngradeSpec <p>降配预检信息</p>
     * @param integer $ApiKeyCount <p>当前已创建的 API Key 数量</p>
     * @param TokenSummary $TokenSummary <p>当前周期 Token 用量明细</p>
     * @param string $ProductType <p>套餐类型。取值：enterprise（企业版专业套餐）、enterprise-auto（企业版轻享套餐）</p>
     * @param string $SpecRuleStatus <p>套餐规格规则状态。取值：locked（已锁定，用 SpecChargeMin／SpecChargeStep 选档）、legacy（未记录规则，沿用账号配置）、error（读取失败，不得回退账号配置）。</p><p>枚举值：</p><ul><li>locked： 已锁定，用 SpecChargeMin／SpecChargeStep 选档</li><li>legacy： 未记录规则，沿用账号配置</li><li>error： 读取失败，不得回退账号配置</li></ul>
     * @param integer $SpecChargeMin <p>套餐购买时可锁定的最低规格，即该套餐可购买的最低积分额度。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
     * @param integer $SpecChargeStep <p>套餐购买时刻锁定的递增步长，即相邻两个合法档位之间的积分差值。后续运营调整客户配置不影响本套餐。仅当 SpecRuleStatus 为 locked 时返回。</p><p>单位：积分</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("TeamId",$param) and $param["TeamId"] !== null) {
            $this->TeamId = $param["TeamId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StopReason",$param) and $param["StopReason"] !== null) {
            $this->StopReason = $param["StopReason"];
        }

        if (array_key_exists("ApiKeyMax",$param) and $param["ApiKeyMax"] !== null) {
            $this->ApiKeyMax = $param["ApiKeyMax"];
        }

        if (array_key_exists("PrepayResourceID",$param) and $param["PrepayResourceID"] !== null) {
            $this->PrepayResourceID = $param["PrepayResourceID"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("PackageInfo",$param) and $param["PackageInfo"] !== null) {
            $this->PackageInfo = new TokenPlanPackageInfo();
            $this->PackageInfo->deserialize($param["PackageInfo"]);
        }

        if (array_key_exists("AutoRenewFlag",$param) and $param["AutoRenewFlag"] !== null) {
            $this->AutoRenewFlag = $param["AutoRenewFlag"];
        }

        if (array_key_exists("DowngradeSpec",$param) and $param["DowngradeSpec"] !== null) {
            $this->DowngradeSpec = new TokenPlanDowngradeSpec();
            $this->DowngradeSpec->deserialize($param["DowngradeSpec"]);
        }

        if (array_key_exists("ApiKeyCount",$param) and $param["ApiKeyCount"] !== null) {
            $this->ApiKeyCount = $param["ApiKeyCount"];
        }

        if (array_key_exists("TokenSummary",$param) and $param["TokenSummary"] !== null) {
            $this->TokenSummary = new TokenSummary();
            $this->TokenSummary->deserialize($param["TokenSummary"]);
        }

        if (array_key_exists("ProductType",$param) and $param["ProductType"] !== null) {
            $this->ProductType = $param["ProductType"];
        }

        if (array_key_exists("SpecRuleStatus",$param) and $param["SpecRuleStatus"] !== null) {
            $this->SpecRuleStatus = $param["SpecRuleStatus"];
        }

        if (array_key_exists("SpecChargeMin",$param) and $param["SpecChargeMin"] !== null) {
            $this->SpecChargeMin = $param["SpecChargeMin"];
        }

        if (array_key_exists("SpecChargeStep",$param) and $param["SpecChargeStep"] !== null) {
            $this->SpecChargeStep = $param["SpecChargeStep"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
