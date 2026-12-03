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
namespace TencentCloud\Trabbit\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyRabbitMQServerlessQueue请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例Id</p>
 * @method string getVirtualHost() 获取<p>Vhost参数</p>
 * @method void setVirtualHost(string $VirtualHost) 设置<p>Vhost参数</p>
 * @method string getQueueName() 获取<p>队列名称</p>
 * @method void setQueueName(string $QueueName) 设置<p>队列名称</p>
 * @method string getRemark() 获取<p>新修改的备注</p>
 * @method void setRemark(string $Remark) 设置<p>新修改的备注</p>
 * @method integer getMessageTTL() 获取<p>MessageTTL参数单位ms,classic类型专用</p>
 * @method void setMessageTTL(integer $MessageTTL) 设置<p>MessageTTL参数单位ms,classic类型专用</p>
 * @method string getDeadLetterExchange() 获取<p>DeadLetterExchange参数。可将过期或被拒绝的消息投往指定的死信 exchange。</p>
 * @method void setDeadLetterExchange(string $DeadLetterExchange) 设置<p>DeadLetterExchange参数。可将过期或被拒绝的消息投往指定的死信 exchange。</p>
 * @method string getDeadLetterRoutingKey() 获取<p>DeadLetterRoutingKey参数。只能包含字母、数字、&quot;.&quot;、&quot;-&quot;，&quot;@&quot;，&quot;_&quot;</p>
 * @method void setDeadLetterRoutingKey(string $DeadLetterRoutingKey) 设置<p>DeadLetterRoutingKey参数。只能包含字母、数字、&quot;.&quot;、&quot;-&quot;，&quot;@&quot;，&quot;_&quot;</p>
 * @method integer getDeliveryLimit() 获取<p>投递次数</p><p>取值范围：[1, 16]</p><p>默认值：16</p>
 * @method void setDeliveryLimit(integer $DeliveryLimit) 设置<p>投递次数</p><p>取值范围：[1, 16]</p><p>默认值：16</p>
 * @method integer getConsumerTimeout() 获取<p>消费超时时间</p><p>取值范围：[30, 720]</p><p>单位：分</p>
 * @method void setConsumerTimeout(integer $ConsumerTimeout) 设置<p>消费超时时间</p><p>取值范围：[30, 720]</p><p>单位：分</p>
 */
class ModifyRabbitMQServerlessQueueRequest extends AbstractModel
{
    /**
     * @var string <p>实例Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Vhost参数</p>
     */
    public $VirtualHost;

    /**
     * @var string <p>队列名称</p>
     */
    public $QueueName;

    /**
     * @var string <p>新修改的备注</p>
     */
    public $Remark;

    /**
     * @var integer <p>MessageTTL参数单位ms,classic类型专用</p>
     */
    public $MessageTTL;

    /**
     * @var string <p>DeadLetterExchange参数。可将过期或被拒绝的消息投往指定的死信 exchange。</p>
     */
    public $DeadLetterExchange;

    /**
     * @var string <p>DeadLetterRoutingKey参数。只能包含字母、数字、&quot;.&quot;、&quot;-&quot;，&quot;@&quot;，&quot;_&quot;</p>
     */
    public $DeadLetterRoutingKey;

    /**
     * @var integer <p>投递次数</p><p>取值范围：[1, 16]</p><p>默认值：16</p>
     */
    public $DeliveryLimit;

    /**
     * @var integer <p>消费超时时间</p><p>取值范围：[30, 720]</p><p>单位：分</p>
     */
    public $ConsumerTimeout;

    /**
     * @param string $InstanceId <p>实例Id</p>
     * @param string $VirtualHost <p>Vhost参数</p>
     * @param string $QueueName <p>队列名称</p>
     * @param string $Remark <p>新修改的备注</p>
     * @param integer $MessageTTL <p>MessageTTL参数单位ms,classic类型专用</p>
     * @param string $DeadLetterExchange <p>DeadLetterExchange参数。可将过期或被拒绝的消息投往指定的死信 exchange。</p>
     * @param string $DeadLetterRoutingKey <p>DeadLetterRoutingKey参数。只能包含字母、数字、&quot;.&quot;、&quot;-&quot;，&quot;@&quot;，&quot;_&quot;</p>
     * @param integer $DeliveryLimit <p>投递次数</p><p>取值范围：[1, 16]</p><p>默认值：16</p>
     * @param integer $ConsumerTimeout <p>消费超时时间</p><p>取值范围：[30, 720]</p><p>单位：分</p>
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

        if (array_key_exists("VirtualHost",$param) and $param["VirtualHost"] !== null) {
            $this->VirtualHost = $param["VirtualHost"];
        }

        if (array_key_exists("QueueName",$param) and $param["QueueName"] !== null) {
            $this->QueueName = $param["QueueName"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("MessageTTL",$param) and $param["MessageTTL"] !== null) {
            $this->MessageTTL = $param["MessageTTL"];
        }

        if (array_key_exists("DeadLetterExchange",$param) and $param["DeadLetterExchange"] !== null) {
            $this->DeadLetterExchange = $param["DeadLetterExchange"];
        }

        if (array_key_exists("DeadLetterRoutingKey",$param) and $param["DeadLetterRoutingKey"] !== null) {
            $this->DeadLetterRoutingKey = $param["DeadLetterRoutingKey"];
        }

        if (array_key_exists("DeliveryLimit",$param) and $param["DeliveryLimit"] !== null) {
            $this->DeliveryLimit = $param["DeliveryLimit"];
        }

        if (array_key_exists("ConsumerTimeout",$param) and $param["ConsumerTimeout"] !== null) {
            $this->ConsumerTimeout = $param["ConsumerTimeout"];
        }
    }
}
