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
 * DescribeAIGWConsumerGroupAIQuotaAllocation请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例Id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例Id</p>
 * @method string getConsumerGroupId() 获取<p>当前消费者组的组织 UUID，与 ResourceType=ConsumerGroup 配额的 ResourceId 相同。</p>
 * @method void setConsumerGroupId(string $ConsumerGroupId) 设置<p>当前消费者组的组织 UUID，与 ResourceType=ConsumerGroup 配额的 ResourceId 相同。</p>
 * @method string getQuotaType() 获取<p>配额类型：RequestCount、TotalToken、Cost。</p>
 * @method void setQuotaType(string $QuotaType) 设置<p>配额类型：RequestCount、TotalToken、Cost。</p>
 * @method string getPeriodUnit() 获取<p>配额周期：Day（日）、Week（周）、Month（月）、Year（年）、Unlimit（不按周期重置，不表示额度无限）。</p>
 * @method void setPeriodUnit(string $PeriodUnit) 设置<p>配额周期：Day（日）、Week（周）、Month（月）、Year（年）、Unlimit（不按周期重置，不表示额度无限）。</p>
 */
class DescribeAIGWConsumerGroupAIQuotaAllocationRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例Id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>当前消费者组的组织 UUID，与 ResourceType=ConsumerGroup 配额的 ResourceId 相同。</p>
     */
    public $ConsumerGroupId;

    /**
     * @var string <p>配额类型：RequestCount、TotalToken、Cost。</p>
     */
    public $QuotaType;

    /**
     * @var string <p>配额周期：Day（日）、Week（周）、Month（月）、Year（年）、Unlimit（不按周期重置，不表示额度无限）。</p>
     */
    public $PeriodUnit;

    /**
     * @param string $GatewayId <p>网关实例Id</p>
     * @param string $ConsumerGroupId <p>当前消费者组的组织 UUID，与 ResourceType=ConsumerGroup 配额的 ResourceId 相同。</p>
     * @param string $QuotaType <p>配额类型：RequestCount、TotalToken、Cost。</p>
     * @param string $PeriodUnit <p>配额周期：Day（日）、Week（周）、Month（月）、Year（年）、Unlimit（不按周期重置，不表示额度无限）。</p>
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

        if (array_key_exists("ConsumerGroupId",$param) and $param["ConsumerGroupId"] !== null) {
            $this->ConsumerGroupId = $param["ConsumerGroupId"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }
    }
}
