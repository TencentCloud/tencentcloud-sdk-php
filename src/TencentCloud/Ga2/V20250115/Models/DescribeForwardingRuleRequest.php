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
namespace TencentCloud\Ga2\V20250115\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeForwardingRule请求参数结构体
 *
 * @method string getGlobalAcceleratorId() 获取<p>全球加速实例ID。</p>
 * @method void setGlobalAcceleratorId(string $GlobalAcceleratorId) 设置<p>全球加速实例ID。</p>
 * @method string getListenerId() 获取<p>监听器ID。</p>
 * @method void setListenerId(string $ListenerId) 设置<p>监听器ID。</p>
 * @method string getForwardingPolicyId() 获取<p>七层转发规则ID。</p>
 * @method void setForwardingPolicyId(string $ForwardingPolicyId) 设置<p>七层转发规则ID。</p>
 * @method integer getOffset() 获取<p>偏移量</p><p>默认值：0</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量</p><p>默认值：0</p>
 * @method integer getLimit() 获取<p>返回数量</p><p>取值范围：[0, 200]</p><p>默认值：20</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量</p><p>取值范围：[0, 200]</p><p>默认值：20</p>
 * @method array getFilters() 获取<p>过滤条件。<li>forwarding-rule-id - String -（过滤条件）规则ID。</li></p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件。<li>forwarding-rule-id - String -（过滤条件）规则ID。</li></p>
 */
class DescribeForwardingRuleRequest extends AbstractModel
{
    /**
     * @var string <p>全球加速实例ID。</p>
     */
    public $GlobalAcceleratorId;

    /**
     * @var string <p>监听器ID。</p>
     */
    public $ListenerId;

    /**
     * @var string <p>七层转发规则ID。</p>
     */
    public $ForwardingPolicyId;

    /**
     * @var integer <p>偏移量</p><p>默认值：0</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数量</p><p>取值范围：[0, 200]</p><p>默认值：20</p>
     */
    public $Limit;

    /**
     * @var array <p>过滤条件。<li>forwarding-rule-id - String -（过滤条件）规则ID。</li></p>
     */
    public $Filters;

    /**
     * @param string $GlobalAcceleratorId <p>全球加速实例ID。</p>
     * @param string $ListenerId <p>监听器ID。</p>
     * @param string $ForwardingPolicyId <p>七层转发规则ID。</p>
     * @param integer $Offset <p>偏移量</p><p>默认值：0</p>
     * @param integer $Limit <p>返回数量</p><p>取值范围：[0, 200]</p><p>默认值：20</p>
     * @param array $Filters <p>过滤条件。<li>forwarding-rule-id - String -（过滤条件）规则ID。</li></p>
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
        if (array_key_exists("GlobalAcceleratorId",$param) and $param["GlobalAcceleratorId"] !== null) {
            $this->GlobalAcceleratorId = $param["GlobalAcceleratorId"];
        }

        if (array_key_exists("ListenerId",$param) and $param["ListenerId"] !== null) {
            $this->ListenerId = $param["ListenerId"];
        }

        if (array_key_exists("ForwardingPolicyId",$param) and $param["ForwardingPolicyId"] !== null) {
            $this->ForwardingPolicyId = $param["ForwardingPolicyId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
