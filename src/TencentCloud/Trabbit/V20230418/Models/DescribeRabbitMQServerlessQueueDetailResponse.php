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
 * DescribeRabbitMQServerlessQueueDetail返回参数结构体
 *
 * @method string getInstanceId() 获取<p>实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例id</p>
 * @method string getVirtualHost() 获取<p>Vhost参数</p>
 * @method void setVirtualHost(string $VirtualHost) 设置<p>Vhost参数</p>
 * @method string getQueueName() 获取<p>队列名称</p>
 * @method void setQueueName(string $QueueName) 设置<p>队列名称</p>
 * @method string getQueueType() 获取<p>队列类型,取值classic或quorum</p>
 * @method void setQueueType(string $QueueType) 设置<p>队列类型,取值classic或quorum</p>
 * @method integer getConsumers() 获取<p>在线消费者数量</p>
 * @method void setConsumers(integer $Consumers) 设置<p>在线消费者数量</p>
 * @method boolean getDurable() 获取<p>持久标记</p>
 * @method void setDurable(boolean $Durable) 设置<p>持久标记</p>
 * @method boolean getAutoDelete() 获取<p>自动清除</p>
 * @method void setAutoDelete(boolean $AutoDelete) 设置<p>自动清除</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method integer getMessageTTL() 获取<p>MessageTTL参数,classic类型专用</p>
 * @method void setMessageTTL(integer $MessageTTL) 设置<p>MessageTTL参数,classic类型专用</p>
 * @method integer getAutoExpire() 获取<p>AutoExpire参数</p>
 * @method void setAutoExpire(integer $AutoExpire) 设置<p>AutoExpire参数</p>
 * @method integer getMaxLength() 获取<p>MaxLength参数</p>
 * @method void setMaxLength(integer $MaxLength) 设置<p>MaxLength参数</p>
 * @method integer getMaxLengthBytes() 获取<p>MaxLengthBytes参数</p>
 * @method void setMaxLengthBytes(integer $MaxLengthBytes) 设置<p>MaxLengthBytes参数</p>
 * @method integer getDeliveryLimit() 获取<p>DeliveryLimit参数,quorum类型专用</p>
 * @method void setDeliveryLimit(integer $DeliveryLimit) 设置<p>DeliveryLimit参数,quorum类型专用</p>
 * @method string getOverflowBehaviour() 获取<p>OverflowBehaviour参数,取值为drop-head, reject-publish或reject-publish-dlx</p>
 * @method void setOverflowBehaviour(string $OverflowBehaviour) 设置<p>OverflowBehaviour参数,取值为drop-head, reject-publish或reject-publish-dlx</p>
 * @method string getDeadLetterExchange() 获取<p>DeadLetterExchange参数</p>
 * @method void setDeadLetterExchange(string $DeadLetterExchange) 设置<p>DeadLetterExchange参数</p>
 * @method string getDeadLetterRoutingKey() 获取<p>DeadLetterRoutingKey参数</p>
 * @method void setDeadLetterRoutingKey(string $DeadLetterRoutingKey) 设置<p>DeadLetterRoutingKey参数</p>
 * @method boolean getSingleActiveConsumer() 获取<p>SingleActiveConsumer参数</p>
 * @method void setSingleActiveConsumer(boolean $SingleActiveConsumer) 设置<p>SingleActiveConsumer参数</p>
 * @method integer getMaximumPriority() 获取<p>MaximumPriority参数,classic类型专用</p>
 * @method void setMaximumPriority(integer $MaximumPriority) 设置<p>MaximumPriority参数,classic类型专用</p>
 * @method boolean getLazyMode() 获取<p>LazyMode参数,classic类型专用</p>
 * @method void setLazyMode(boolean $LazyMode) 设置<p>LazyMode参数,classic类型专用</p>
 * @method string getMasterLocator() 获取<p>MasterLocator参数,classic类型专用</p>
 * @method void setMasterLocator(string $MasterLocator) 设置<p>MasterLocator参数,classic类型专用</p>
 * @method integer getMaxInMemoryLength() 获取<p>MaxInMemoryLength参数,quorum类型专用</p>
 * @method void setMaxInMemoryLength(integer $MaxInMemoryLength) 设置<p>MaxInMemoryLength参数,quorum类型专用</p>
 * @method integer getMaxInMemoryBytes() 获取<p>MaxInMemoryBytes参数,quorum类型专用</p>
 * @method void setMaxInMemoryBytes(integer $MaxInMemoryBytes) 设置<p>MaxInMemoryBytes参数,quorum类型专用</p>
 * @method integer getCreateTime() 获取<p>创建时间戳,单位秒</p>
 * @method void setCreateTime(integer $CreateTime) 设置<p>创建时间戳,单位秒</p>
 * @method string getNode() 获取<p>节点</p>
 * @method void setNode(string $Node) 设置<p>节点</p>
 * @method string getDeadLetterStrategy() 获取<p>仲裁队列死信一致性策略</p>
 * @method void setDeadLetterStrategy(string $DeadLetterStrategy) 设置<p>仲裁队列死信一致性策略</p>
 * @method string getQueueLeaderLocator() 获取<p>仲裁队列的领导者选举策略</p>
 * @method void setQueueLeaderLocator(string $QueueLeaderLocator) 设置<p>仲裁队列的领导者选举策略</p>
 * @method integer getQuorumInitialGroupSize() 获取<p>仲裁队列的初始副本组大小</p>
 * @method void setQuorumInitialGroupSize(integer $QuorumInitialGroupSize) 设置<p>仲裁队列的初始副本组大小</p>
 * @method boolean getExclusive() 获取<p>是否为独占队列</p>
 * @method void setExclusive(boolean $Exclusive) 设置<p>是否为独占队列</p>
 * @method string getPolicy() 获取<p>生效的策略名</p>
 * @method void setPolicy(string $Policy) 设置<p>生效的策略名</p>
 * @method string getArguments() 获取<p>扩展参数 key-value</p>
 * @method void setArguments(string $Arguments) 设置<p>扩展参数 key-value</p>
 * @method integer getConsumerTimeout() 获取<p>消费超时时间</p><p>单位：分</p><p>默认值：30</p>
 * @method void setConsumerTimeout(integer $ConsumerTimeout) 设置<p>消费超时时间</p><p>单位：分</p><p>默认值：30</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeRabbitMQServerlessQueueDetailResponse extends AbstractModel
{
    /**
     * @var string <p>实例id</p>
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
     * @var string <p>队列类型,取值classic或quorum</p>
     */
    public $QueueType;

    /**
     * @var integer <p>在线消费者数量</p>
     */
    public $Consumers;

    /**
     * @var boolean <p>持久标记</p>
     */
    public $Durable;

    /**
     * @var boolean <p>自动清除</p>
     */
    public $AutoDelete;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var integer <p>MessageTTL参数,classic类型专用</p>
     */
    public $MessageTTL;

    /**
     * @var integer <p>AutoExpire参数</p>
     */
    public $AutoExpire;

    /**
     * @var integer <p>MaxLength参数</p>
     */
    public $MaxLength;

    /**
     * @var integer <p>MaxLengthBytes参数</p>
     */
    public $MaxLengthBytes;

    /**
     * @var integer <p>DeliveryLimit参数,quorum类型专用</p>
     */
    public $DeliveryLimit;

    /**
     * @var string <p>OverflowBehaviour参数,取值为drop-head, reject-publish或reject-publish-dlx</p>
     */
    public $OverflowBehaviour;

    /**
     * @var string <p>DeadLetterExchange参数</p>
     */
    public $DeadLetterExchange;

    /**
     * @var string <p>DeadLetterRoutingKey参数</p>
     */
    public $DeadLetterRoutingKey;

    /**
     * @var boolean <p>SingleActiveConsumer参数</p>
     */
    public $SingleActiveConsumer;

    /**
     * @var integer <p>MaximumPriority参数,classic类型专用</p>
     */
    public $MaximumPriority;

    /**
     * @var boolean <p>LazyMode参数,classic类型专用</p>
     */
    public $LazyMode;

    /**
     * @var string <p>MasterLocator参数,classic类型专用</p>
     */
    public $MasterLocator;

    /**
     * @var integer <p>MaxInMemoryLength参数,quorum类型专用</p>
     */
    public $MaxInMemoryLength;

    /**
     * @var integer <p>MaxInMemoryBytes参数,quorum类型专用</p>
     */
    public $MaxInMemoryBytes;

    /**
     * @var integer <p>创建时间戳,单位秒</p>
     */
    public $CreateTime;

    /**
     * @var string <p>节点</p>
     */
    public $Node;

    /**
     * @var string <p>仲裁队列死信一致性策略</p>
     */
    public $DeadLetterStrategy;

    /**
     * @var string <p>仲裁队列的领导者选举策略</p>
     */
    public $QueueLeaderLocator;

    /**
     * @var integer <p>仲裁队列的初始副本组大小</p>
     */
    public $QuorumInitialGroupSize;

    /**
     * @var boolean <p>是否为独占队列</p>
     */
    public $Exclusive;

    /**
     * @var string <p>生效的策略名</p>
     */
    public $Policy;

    /**
     * @var string <p>扩展参数 key-value</p>
     */
    public $Arguments;

    /**
     * @var integer <p>消费超时时间</p><p>单位：分</p><p>默认值：30</p>
     */
    public $ConsumerTimeout;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $InstanceId <p>实例id</p>
     * @param string $VirtualHost <p>Vhost参数</p>
     * @param string $QueueName <p>队列名称</p>
     * @param string $QueueType <p>队列类型,取值classic或quorum</p>
     * @param integer $Consumers <p>在线消费者数量</p>
     * @param boolean $Durable <p>持久标记</p>
     * @param boolean $AutoDelete <p>自动清除</p>
     * @param string $Remark <p>备注</p>
     * @param integer $MessageTTL <p>MessageTTL参数,classic类型专用</p>
     * @param integer $AutoExpire <p>AutoExpire参数</p>
     * @param integer $MaxLength <p>MaxLength参数</p>
     * @param integer $MaxLengthBytes <p>MaxLengthBytes参数</p>
     * @param integer $DeliveryLimit <p>DeliveryLimit参数,quorum类型专用</p>
     * @param string $OverflowBehaviour <p>OverflowBehaviour参数,取值为drop-head, reject-publish或reject-publish-dlx</p>
     * @param string $DeadLetterExchange <p>DeadLetterExchange参数</p>
     * @param string $DeadLetterRoutingKey <p>DeadLetterRoutingKey参数</p>
     * @param boolean $SingleActiveConsumer <p>SingleActiveConsumer参数</p>
     * @param integer $MaximumPriority <p>MaximumPriority参数,classic类型专用</p>
     * @param boolean $LazyMode <p>LazyMode参数,classic类型专用</p>
     * @param string $MasterLocator <p>MasterLocator参数,classic类型专用</p>
     * @param integer $MaxInMemoryLength <p>MaxInMemoryLength参数,quorum类型专用</p>
     * @param integer $MaxInMemoryBytes <p>MaxInMemoryBytes参数,quorum类型专用</p>
     * @param integer $CreateTime <p>创建时间戳,单位秒</p>
     * @param string $Node <p>节点</p>
     * @param string $DeadLetterStrategy <p>仲裁队列死信一致性策略</p>
     * @param string $QueueLeaderLocator <p>仲裁队列的领导者选举策略</p>
     * @param integer $QuorumInitialGroupSize <p>仲裁队列的初始副本组大小</p>
     * @param boolean $Exclusive <p>是否为独占队列</p>
     * @param string $Policy <p>生效的策略名</p>
     * @param string $Arguments <p>扩展参数 key-value</p>
     * @param integer $ConsumerTimeout <p>消费超时时间</p><p>单位：分</p><p>默认值：30</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("VirtualHost",$param) and $param["VirtualHost"] !== null) {
            $this->VirtualHost = $param["VirtualHost"];
        }

        if (array_key_exists("QueueName",$param) and $param["QueueName"] !== null) {
            $this->QueueName = $param["QueueName"];
        }

        if (array_key_exists("QueueType",$param) and $param["QueueType"] !== null) {
            $this->QueueType = $param["QueueType"];
        }

        if (array_key_exists("Consumers",$param) and $param["Consumers"] !== null) {
            $this->Consumers = $param["Consumers"];
        }

        if (array_key_exists("Durable",$param) and $param["Durable"] !== null) {
            $this->Durable = $param["Durable"];
        }

        if (array_key_exists("AutoDelete",$param) and $param["AutoDelete"] !== null) {
            $this->AutoDelete = $param["AutoDelete"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("MessageTTL",$param) and $param["MessageTTL"] !== null) {
            $this->MessageTTL = $param["MessageTTL"];
        }

        if (array_key_exists("AutoExpire",$param) and $param["AutoExpire"] !== null) {
            $this->AutoExpire = $param["AutoExpire"];
        }

        if (array_key_exists("MaxLength",$param) and $param["MaxLength"] !== null) {
            $this->MaxLength = $param["MaxLength"];
        }

        if (array_key_exists("MaxLengthBytes",$param) and $param["MaxLengthBytes"] !== null) {
            $this->MaxLengthBytes = $param["MaxLengthBytes"];
        }

        if (array_key_exists("DeliveryLimit",$param) and $param["DeliveryLimit"] !== null) {
            $this->DeliveryLimit = $param["DeliveryLimit"];
        }

        if (array_key_exists("OverflowBehaviour",$param) and $param["OverflowBehaviour"] !== null) {
            $this->OverflowBehaviour = $param["OverflowBehaviour"];
        }

        if (array_key_exists("DeadLetterExchange",$param) and $param["DeadLetterExchange"] !== null) {
            $this->DeadLetterExchange = $param["DeadLetterExchange"];
        }

        if (array_key_exists("DeadLetterRoutingKey",$param) and $param["DeadLetterRoutingKey"] !== null) {
            $this->DeadLetterRoutingKey = $param["DeadLetterRoutingKey"];
        }

        if (array_key_exists("SingleActiveConsumer",$param) and $param["SingleActiveConsumer"] !== null) {
            $this->SingleActiveConsumer = $param["SingleActiveConsumer"];
        }

        if (array_key_exists("MaximumPriority",$param) and $param["MaximumPriority"] !== null) {
            $this->MaximumPriority = $param["MaximumPriority"];
        }

        if (array_key_exists("LazyMode",$param) and $param["LazyMode"] !== null) {
            $this->LazyMode = $param["LazyMode"];
        }

        if (array_key_exists("MasterLocator",$param) and $param["MasterLocator"] !== null) {
            $this->MasterLocator = $param["MasterLocator"];
        }

        if (array_key_exists("MaxInMemoryLength",$param) and $param["MaxInMemoryLength"] !== null) {
            $this->MaxInMemoryLength = $param["MaxInMemoryLength"];
        }

        if (array_key_exists("MaxInMemoryBytes",$param) and $param["MaxInMemoryBytes"] !== null) {
            $this->MaxInMemoryBytes = $param["MaxInMemoryBytes"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Node",$param) and $param["Node"] !== null) {
            $this->Node = $param["Node"];
        }

        if (array_key_exists("DeadLetterStrategy",$param) and $param["DeadLetterStrategy"] !== null) {
            $this->DeadLetterStrategy = $param["DeadLetterStrategy"];
        }

        if (array_key_exists("QueueLeaderLocator",$param) and $param["QueueLeaderLocator"] !== null) {
            $this->QueueLeaderLocator = $param["QueueLeaderLocator"];
        }

        if (array_key_exists("QuorumInitialGroupSize",$param) and $param["QuorumInitialGroupSize"] !== null) {
            $this->QuorumInitialGroupSize = $param["QuorumInitialGroupSize"];
        }

        if (array_key_exists("Exclusive",$param) and $param["Exclusive"] !== null) {
            $this->Exclusive = $param["Exclusive"];
        }

        if (array_key_exists("Policy",$param) and $param["Policy"] !== null) {
            $this->Policy = $param["Policy"];
        }

        if (array_key_exists("Arguments",$param) and $param["Arguments"] !== null) {
            $this->Arguments = $param["Arguments"];
        }

        if (array_key_exists("ConsumerTimeout",$param) and $param["ConsumerTimeout"] !== null) {
            $this->ConsumerTimeout = $param["ConsumerTimeout"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
