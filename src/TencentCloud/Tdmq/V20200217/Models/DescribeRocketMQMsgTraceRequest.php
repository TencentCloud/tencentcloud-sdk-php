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
 * DescribeRocketMQMsgTrace请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群id</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群id</p>
 * @method string getEnvironmentId() 获取<p>命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
 * @method void setEnvironmentId(string $EnvironmentId) 设置<p>命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
 * @method string getTopicName() 获取<p>主题，rocketmq查询死信时值为groupId</p>
 * @method void setTopicName(string $TopicName) 设置<p>主题，rocketmq查询死信时值为groupId</p>
 * @method string getMsgId() 获取<p>消息id</p>
 * @method void setMsgId(string $MsgId) 设置<p>消息id</p>
 * @method string getGroupName() 获取<p>消费组、订阅</p>
 * @method void setGroupName(string $GroupName) 设置<p>消费组、订阅</p>
 * @method boolean getQueryDLQMsg() 获取<p>查询死信时该值为true</p>
 * @method void setQueryDLQMsg(boolean $QueryDLQMsg) 设置<p>查询死信时该值为true</p>
 * @method string getQueryDeadLetterMessage() 获取<p>查询死信时该值为true</p>
 * @method void setQueryDeadLetterMessage(string $QueryDeadLetterMessage) 设置<p>查询死信时该值为true</p>
 * @method boolean getQueryDelayMessage() 获取<p>是否在查询延迟消息的轨迹</p><p>枚举值：</p><ul><li>true： 查询延迟消息轨迹</li><li>false： 查询非延迟消息轨迹</li></ul>
 * @method void setQueryDelayMessage(boolean $QueryDelayMessage) 设置<p>是否在查询延迟消息的轨迹</p><p>枚举值：</p><ul><li>true： 查询延迟消息轨迹</li><li>false： 查询非延迟消息轨迹</li></ul>
 * @method boolean getQueryRetryMessage() 获取<p>是否为重试消息</p>
 * @method void setQueryRetryMessage(boolean $QueryRetryMessage) 设置<p>是否为重试消息</p>
 */
class DescribeRocketMQMsgTraceRequest extends AbstractModel
{
    /**
     * @var string <p>集群id</p>
     */
    public $ClusterId;

    /**
     * @var string <p>命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
     */
    public $EnvironmentId;

    /**
     * @var string <p>主题，rocketmq查询死信时值为groupId</p>
     */
    public $TopicName;

    /**
     * @var string <p>消息id</p>
     */
    public $MsgId;

    /**
     * @var string <p>消费组、订阅</p>
     */
    public $GroupName;

    /**
     * @var boolean <p>查询死信时该值为true</p>
     * @deprecated
     */
    public $QueryDLQMsg;

    /**
     * @var string <p>查询死信时该值为true</p>
     */
    public $QueryDeadLetterMessage;

    /**
     * @var boolean <p>是否在查询延迟消息的轨迹</p><p>枚举值：</p><ul><li>true： 查询延迟消息轨迹</li><li>false： 查询非延迟消息轨迹</li></ul>
     */
    public $QueryDelayMessage;

    /**
     * @var boolean <p>是否为重试消息</p>
     */
    public $QueryRetryMessage;

    /**
     * @param string $ClusterId <p>集群id</p>
     * @param string $EnvironmentId <p>命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
     * @param string $TopicName <p>主题，rocketmq查询死信时值为groupId</p>
     * @param string $MsgId <p>消息id</p>
     * @param string $GroupName <p>消费组、订阅</p>
     * @param boolean $QueryDLQMsg <p>查询死信时该值为true</p>
     * @param string $QueryDeadLetterMessage <p>查询死信时该值为true</p>
     * @param boolean $QueryDelayMessage <p>是否在查询延迟消息的轨迹</p><p>枚举值：</p><ul><li>true： 查询延迟消息轨迹</li><li>false： 查询非延迟消息轨迹</li></ul>
     * @param boolean $QueryRetryMessage <p>是否为重试消息</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("EnvironmentId",$param) and $param["EnvironmentId"] !== null) {
            $this->EnvironmentId = $param["EnvironmentId"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("MsgId",$param) and $param["MsgId"] !== null) {
            $this->MsgId = $param["MsgId"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("QueryDLQMsg",$param) and $param["QueryDLQMsg"] !== null) {
            $this->QueryDLQMsg = $param["QueryDLQMsg"];
        }

        if (array_key_exists("QueryDeadLetterMessage",$param) and $param["QueryDeadLetterMessage"] !== null) {
            $this->QueryDeadLetterMessage = $param["QueryDeadLetterMessage"];
        }

        if (array_key_exists("QueryDelayMessage",$param) and $param["QueryDelayMessage"] !== null) {
            $this->QueryDelayMessage = $param["QueryDelayMessage"];
        }

        if (array_key_exists("QueryRetryMessage",$param) and $param["QueryRetryMessage"] !== null) {
            $this->QueryRetryMessage = $param["QueryRetryMessage"];
        }
    }
}
