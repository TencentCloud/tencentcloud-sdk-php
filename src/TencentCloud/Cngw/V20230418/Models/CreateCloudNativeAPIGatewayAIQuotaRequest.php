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
 * CreateCloudNativeAPIGatewayAIQuota请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例 id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例 id</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
 * @method string getQuotaType() 获取<p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token总数</li><li>Cost： 成本</li></ul>
 * @method void setQuotaType(string $QuotaType) 设置<p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token总数</li><li>Cost： 成本</li></ul>
 * @method string getPeriodUnit() 获取<p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) 设置<p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
 * @method string getResourceId() 获取<p>消费者 ID。ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>消费者 ID。ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
 * @method boolean getEnabled() 获取<p>启动</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>启动</p>
 * @method integer getQuotaLimit() 获取<p>配额</p>
 * @method void setQuotaLimit(integer $QuotaLimit) 设置<p>配额</p>
 * @method string getExceedAction() 获取<p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul><p>Scope=Specified场景，强制为Reject</p>
 * @method void setExceedAction(string $ExceedAction) 设置<p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul><p>Scope=Specified场景，强制为Reject</p>
 * @method string getCacheHitStat() 获取<p>缓存是否计入</p>
 * @method void setCacheHitStat(string $CacheHitStat) 设置<p>缓存是否计入</p>
 * @method string getScope() 获取<p>Consumer粒度下某配额资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某配额资源的全部子资源</li><li>Specified： 某配额资源的指定子资源</li></ul><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
 * @method void setScope(string $Scope) 设置<p>Consumer粒度下某配额资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某配额资源的全部子资源</li><li>Specified： 某配额资源的指定子资源</li></ul><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
 * @method string getSubResourceType() 获取<p>Consumer粒度下的配额资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul><p>默认值：ModelService</p>
 * @method void setSubResourceType(string $SubResourceType) 设置<p>Consumer粒度下的配额资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul><p>默认值：ModelService</p>
 * @method array getSubResources() 获取<p>Consumer粒度下的配额资源的子资源信息列表</p>
 * @method void setSubResources(array $SubResources) 设置<p>Consumer粒度下的配额资源的子资源信息列表</p>
 * @method boolean getSetExceedPercentage() 获取<p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
 * @method void setSetExceedPercentage(boolean $SetExceedPercentage) 设置<p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
 * @method integer getExceedPercentage() 获取<p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
 * @method void setExceedPercentage(integer $ExceedPercentage) 设置<p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
 * @method boolean getQuotaCarryOverEnabled() 获取<p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
 * @method void setQuotaCarryOverEnabled(boolean $QuotaCarryOverEnabled) 设置<p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
 * @method integer getQuotaCarryOverLimit() 获取<p>月末结转额度上限，QuotaCarryOverEnabled=true 时必填，需 &gt;0 且 ≤ QuotaLimit；QuotaCarryOverEnabled=false 时忽略该字段</p>
 * @method void setQuotaCarryOverLimit(integer $QuotaCarryOverLimit) 设置<p>月末结转额度上限，QuotaCarryOverEnabled=true 时必填，需 &gt;0 且 ≤ QuotaLimit；QuotaCarryOverEnabled=false 时忽略该字段</p>
 * @method string getUserScope() 获取<p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
 * @method void setUserScope(string $UserScope) 设置<p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
 * @method string getUserId() 获取<p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
 * @method void setUserId(string $UserId) 设置<p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
 */
class CreateCloudNativeAPIGatewayAIQuotaRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例 id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token总数</li><li>Cost： 成本</li></ul>
     */
    public $QuotaType;

    /**
     * @var string <p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
     */
    public $PeriodUnit;

    /**
     * @var string <p>消费者 ID。ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
     */
    public $ResourceId;

    /**
     * @var boolean <p>启动</p>
     */
    public $Enabled;

    /**
     * @var integer <p>配额</p>
     */
    public $QuotaLimit;

    /**
     * @var string <p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul><p>Scope=Specified场景，强制为Reject</p>
     */
    public $ExceedAction;

    /**
     * @var string <p>缓存是否计入</p>
     */
    public $CacheHitStat;

    /**
     * @var string <p>Consumer粒度下某配额资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某配额资源的全部子资源</li><li>Specified： 某配额资源的指定子资源</li></ul><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
     */
    public $Scope;

    /**
     * @var string <p>Consumer粒度下的配额资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul><p>默认值：ModelService</p>
     */
    public $SubResourceType;

    /**
     * @var array <p>Consumer粒度下的配额资源的子资源信息列表</p>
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
     * @var integer <p>月末结转额度上限，QuotaCarryOverEnabled=true 时必填，需 &gt;0 且 ≤ QuotaLimit；QuotaCarryOverEnabled=false 时忽略该字段</p>
     */
    public $QuotaCarryOverLimit;

    /**
     * @var string <p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
     */
    public $UserScope;

    /**
     * @var string <p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
     */
    public $UserId;

    /**
     * @param string $GatewayId <p>网关实例 id</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
     * @param string $QuotaType <p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： token总数</li><li>Cost： 成本</li></ul>
     * @param string $PeriodUnit <p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
     * @param string $ResourceId <p>消费者 ID。ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
     * @param boolean $Enabled <p>启动</p>
     * @param integer $QuotaLimit <p>配额</p>
     * @param string $ExceedAction <p>配额超限行为</p><p>枚举值：</p><ul><li>Reject： 拒绝请求</li><li>AllowOverage： 允许超支</li></ul><p>Scope=Specified场景，强制为Reject</p>
     * @param string $CacheHitStat <p>缓存是否计入</p>
     * @param string $Scope <p>Consumer粒度下某配额资源的子资源范围</p><p>枚举值：</p><ul><li>All： 某配额资源的全部子资源</li><li>Specified： 某配额资源的指定子资源</li></ul><p>Scope 切换时必传（All / Specified）；不传表示不切换</p>
     * @param string $SubResourceType <p>Consumer粒度下的配额资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li></ul><p>默认值：ModelService</p>
     * @param array $SubResources <p>Consumer粒度下的配额资源的子资源信息列表</p>
     * @param boolean $SetExceedPercentage <p>是否设置超量百分比，仅 Consumer 的 AllowOverage 场景可用；ConsumerGroup 必须为 false。</p>
     * @param integer $ExceedPercentage <p>超量百分比，仅 Consumer 开启 SetExceedPercentage 时设置，范围 1～100；ConsumerGroup 不支持超量百分比。</p>
     * @param boolean $QuotaCarryOverEnabled <p>月度结转开关，默认 false。仅 PeriodUnit=Month 且 ResourceType=Consumer 且 SubResourceType=ModelService 且 Scope=All 时允许传 true。</p>
     * @param integer $QuotaCarryOverLimit <p>月末结转额度上限，QuotaCarryOverEnabled=true 时必填，需 &gt;0 且 ≤ QuotaLimit；QuotaCarryOverEnabled=false 时忽略该字段</p>
     * @param string $UserScope <p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
     * @param string $UserId <p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("QuotaLimit",$param) and $param["QuotaLimit"] !== null) {
            $this->QuotaLimit = $param["QuotaLimit"];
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

        if (array_key_exists("UserScope",$param) and $param["UserScope"] !== null) {
            $this->UserScope = $param["UserScope"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }
    }
}
