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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteRabbitMQPrometheusEndpoint请求参数结构体
 *
 * @method string getInstanceId() 获取<p>RabbitMQ 实例 ID，形如 amqp-xxxxxxxx</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>RabbitMQ 实例 ID，形如 amqp-xxxxxxxx</p>
 * @method string getVpcId() 获取<p>私有网络 VPC ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>私有网络 VPC ID</p>
 * @method string getSubnetId() 获取<p>子网 ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网 ID</p>
 * @method string getVpcEndpoint() 获取<p>接入点端点地址，格式为 &lt;IP&gt;:&lt;Port&gt;，例如 10.0.0.1:15692</p>
 * @method void setVpcEndpoint(string $VpcEndpoint) 设置<p>接入点端点地址，格式为 &lt;IP&gt;:&lt;Port&gt;，例如 10.0.0.1:15692</p>
 */
class DeleteRabbitMQPrometheusEndpointRequest extends AbstractModel
{
    /**
     * @var string <p>RabbitMQ 实例 ID，形如 amqp-xxxxxxxx</p>
     */
    public $InstanceId;

    /**
     * @var string <p>私有网络 VPC ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网 ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>接入点端点地址，格式为 &lt;IP&gt;:&lt;Port&gt;，例如 10.0.0.1:15692</p>
     */
    public $VpcEndpoint;

    /**
     * @param string $InstanceId <p>RabbitMQ 实例 ID，形如 amqp-xxxxxxxx</p>
     * @param string $VpcId <p>私有网络 VPC ID</p>
     * @param string $SubnetId <p>子网 ID</p>
     * @param string $VpcEndpoint <p>接入点端点地址，格式为 &lt;IP&gt;:&lt;Port&gt;，例如 10.0.0.1:15692</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VpcEndpoint",$param) and $param["VpcEndpoint"] !== null) {
            $this->VpcEndpoint = $param["VpcEndpoint"];
        }
    }
}
