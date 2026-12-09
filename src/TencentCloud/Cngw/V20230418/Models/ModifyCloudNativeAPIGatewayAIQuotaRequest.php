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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyCloudNativeAPIGatewayAIQuota请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例Id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例Id</p>
 * @method string getId() 获取<p>配额id</p>
 * @method void setId(string $Id) 设置<p>配额id</p>
 * @method string getQuotaType() 获取<p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token 数</li><li>Cost： 成本</li></ul>
 * @method void setQuotaType(string $QuotaType) 设置<p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token 数</li><li>Cost： 成本</li></ul>
 * @method string getPeriodUnit() 获取<p>配额周期单位</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) 设置<p>配额周期单位</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li></ul>
 * @method integer getQuotaLimit() 获取<p>配额</p>
 * @method void setQuotaLimit(integer $QuotaLimit) 设置<p>配额</p>
 * @method boolean getEnabled() 获取<p>启用</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>启用</p>
 * @method string getExceedAction() 获取<p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul>
 * @method void setExceedAction(string $ExceedAction) 设置<p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul>
 * @method string getCacheHitStat() 获取<p>缓存是否计入</p>
 * @method void setCacheHitStat(string $CacheHitStat) 设置<p>缓存是否计入</p>
 * @method string getScope() 获取<p>某资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某资源的全部子资源</li><li>Specified： 某资源的指定子资源</li></ul><p>默认值：All</p><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
 * @method void setScope(string $Scope) 设置<p>某资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某资源的全部子资源</li><li>Specified： 某资源的指定子资源</li></ul><p>默认值：All</p><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
 * @method string getSubResourceType() 获取<p>资源名称</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul>
 * @method void setSubResourceType(string $SubResourceType) 设置<p>资源名称</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul>
 * @method array getSubResources() 获取<p>子资源信息</p>
 * @method void setSubResources(array $SubResources) 设置<p>子资源信息</p>
 * @method boolean getSetExceedPercentage() 获取<p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
 * @method void setSetExceedPercentage(boolean $SetExceedPercentage) 设置<p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
 * @method integer getExceedPercentage() 获取<p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
 * @method void setExceedPercentage(integer $ExceedPercentage) 设置<p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
 * @method boolean getQuotaCarryOverEnabled() 获取<p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
 * @method void setQuotaCarryOverEnabled(boolean $QuotaCarryOverEnabled) 设置<p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
 * @method integer getQuotaCarryOverLimit() 获取<p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
 * @method void setQuotaCarryOverLimit(integer $QuotaCarryOverLimit) 设置<p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
 */
class ModifyCloudNativeAPIGatewayAIQuotaRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例Id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>配额id</p>
     */
    public $Id;

    /**
     * @var string <p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token 数</li><li>Cost： 成本</li></ul>
     */
    public $QuotaType;

    /**
     * @var string <p>配额周期单位</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li></ul>
     */
    public $PeriodUnit;

    /**
     * @var integer <p>配额</p>
     */
    public $QuotaLimit;

    /**
     * @var boolean <p>启用</p>
     */
    public $Enabled;

    /**
     * @var string <p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul>
     */
    public $ExceedAction;

    /**
     * @var string <p>缓存是否计入</p>
     */
    public $CacheHitStat;

    /**
     * @var string <p>某资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某资源的全部子资源</li><li>Specified： 某资源的指定子资源</li></ul><p>默认值：All</p><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
     */
    public $Scope;

    /**
     * @var string <p>资源名称</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul>
     */
    public $SubResourceType;

    /**
     * @var array <p>子资源信息</p>
     */
    public $SubResources;

    /**
     * @var boolean <p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
     */
    public $SetExceedPercentage;

    /**
     * @var integer <p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
     */
    public $ExceedPercentage;

    /**
     * @var boolean <p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
     */
    public $QuotaCarryOverEnabled;

    /**
     * @var integer <p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
     */
    public $QuotaCarryOverLimit;

    /**
     * @param string $GatewayId <p>网关实例Id</p>
     * @param string $Id <p>配额id</p>
     * @param string $QuotaType <p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token 数</li><li>Cost： 成本</li></ul>
     * @param string $PeriodUnit <p>配额周期单位</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li></ul>
     * @param integer $QuotaLimit <p>配额</p>
     * @param boolean $Enabled <p>启用</p>
     * @param string $ExceedAction <p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul>
     * @param string $CacheHitStat <p>缓存是否计入</p>
     * @param string $Scope <p>某资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某资源的全部子资源</li><li>Specified： 某资源的指定子资源</li></ul><p>默认值：All</p><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
     * @param string $SubResourceType <p>资源名称</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul>
     * @param array $SubResources <p>子资源信息</p>
     * @param boolean $SetExceedPercentage <p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
     * @param integer $ExceedPercentage <p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
     * @param boolean $QuotaCarryOverEnabled <p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
     * @param integer $QuotaCarryOverLimit <p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }

        if (array_key_exists("QuotaLimit",$param) and $param["QuotaLimit"] !== null) {
            $this->QuotaLimit = $param["QuotaLimit"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("ExceedAction",$param) and $param["ExceedAction"] !== null) {
            $this->ExceedAction = $param["ExceedAction"];
        }

        if (array_key_exists("CacheHitStat",$param) and $param["CacheHitStat"] !== null) {
            $this->CacheHitStat = $param["CacheHitStat"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("SubResourceType",$param) and $param["SubResourceType"] !== null) {
            $this->SubResourceType = $param["SubResourceType"];
        }

        if (array_key_exists("SubResources",$param) and $param["SubResources"] !== null) {
            $this->SubResources = [];
            foreach ($param["SubResources"] as $key => $value){
                $obj = new AIGWQuotaSubItem();
                $obj->deserialize($value);
                array_push($this->SubResources, $obj);
            }
        }

        if (array_key_exists("SetExceedPercentage",$param) and $param["SetExceedPercentage"] !== null) {
            $this->SetExceedPercentage = $param["SetExceedPercentage"];
        }

        if (array_key_exists("ExceedPercentage",$param) and $param["ExceedPercentage"] !== null) {
            $this->ExceedPercentage = $param["ExceedPercentage"];
        }

        if (array_key_exists("QuotaCarryOverEnabled",$param) and $param["QuotaCarryOverEnabled"] !== null) {
            $this->QuotaCarryOverEnabled = $param["QuotaCarryOverEnabled"];
        }

        if (array_key_exists("QuotaCarryOverLimit",$param) and $param["QuotaCarryOverLimit"] !== null) {
            $this->QuotaCarryOverLimit = $param["QuotaCarryOverLimit"];
        }
    }
}
