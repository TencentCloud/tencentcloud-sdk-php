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
 * CheckCloudNativeAPIGatewayAIQuotaConflict请求参数结构体
 *
 * @method string getGatewayId() 获取<p>实例id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>实例id</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
 * @method string getQuotaType() 获取<p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： 总token</li><li>Cost： 成本</li></ul>
 * @method void setQuotaType(string $QuotaType) 设置<p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： 总token</li><li>Cost： 成本</li></ul>
 * @method string getPeriodUnit() 获取<p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) 设置<p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
 * @method string getResourceId() 获取<p>资源 ID。Consumer 传消费者 ID；ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源 ID。Consumer 传消费者 ID；ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
 * @method string getSubResourceType() 获取<p>配额子资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li><li>MCPServer： MCP服务</li><li>MCPTool： MCP工具</li></ul><p>默认值：ModelService</p>
 * @method void setSubResourceType(string $SubResourceType) 设置<p>配额子资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li><li>MCPServer： MCP服务</li><li>MCPTool： MCP工具</li></ul><p>默认值：ModelService</p>
 * @method string getUserScope() 获取<p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
 * @method void setUserScope(string $UserScope) 设置<p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
 * @method string getUserId() 获取<p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
 * @method void setUserId(string $UserId) 设置<p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
 */
class CheckCloudNativeAPIGatewayAIQuotaConflictRequest extends AbstractModel
{
    /**
     * @var string <p>实例id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： 总token</li><li>Cost： 成本</li></ul>
     */
    public $QuotaType;

    /**
     * @var string <p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
     */
    public $PeriodUnit;

    /**
     * @var string <p>资源 ID。Consumer 传消费者 ID；ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
     */
    public $ResourceId;

    /**
     * @var string <p>配额子资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li><li>MCPServer： MCP服务</li><li>MCPTool： MCP工具</li></ul><p>默认值：ModelService</p>
     */
    public $SubResourceType;

    /**
     * @var string <p>仅 ResourceType=User 时必填。Each 为每个用户配置独立额度，Specified 为一个指定用户配置独立额度。相同子资源类型、配额类型和周期下，启用的指定用户规则优先。</p>
     */
    public $UserScope;

    /**
     * @var string <p>UserScope=Specified 时必填一个用户 ID。UserScope=Each 时省略或传空串。去除首尾 ASCII 空白后长度为 1～128 字节，区分大小写，仅支持英文字母、数字和字符 _、-、.、@。</p>
     */
    public $UserId;

    /**
     * @param string $GatewayId <p>实例id</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>Consumer： 消费者</li><li>ConsumerGroup： 消费者组 / 组织节点</li><li>ModelService： 模型服务</li></ul>
     * @param string $QuotaType <p>配额类型</p><p>枚举值：</p><ul><li>RequestCount： 请求数</li><li>TotalToken： 总token</li><li>Cost： 成本</li></ul>
     * @param string $PeriodUnit <p>配额周期</p><p>枚举值：</p><ul><li>Day： 天</li><li>Week： 周</li><li>Month： 月</li><li>Year： 年</li></ul>
     * @param string $ResourceId <p>资源 ID。Consumer 传消费者 ID；ResourceType=ConsumerGroup 时填写组织节点 UUID。</p>
     * @param string $SubResourceType <p>配额子资源类型</p><p>枚举值：</p><ul><li>ModelService： 模型服务</li><li>MCPServer： MCP服务</li><li>MCPTool： MCP工具</li></ul><p>默认值：ModelService</p>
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

        if (array_key_exists("SubResourceType",$param) and $param["SubResourceType"] !== null) {
            $this->SubResourceType = $param["SubResourceType"];
        }

        if (array_key_exists("UserScope",$param) and $param["UserScope"] !== null) {
            $this->UserScope = $param["UserScope"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }
    }
}
