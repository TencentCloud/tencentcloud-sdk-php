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
 * ExportRocketMQMessageDetail请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群id</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群id</p>
 * @method string getEnvironmentId() 获取<p>应用命名空间</p>
 * @method void setEnvironmentId(string $EnvironmentId) 设置<p>应用命名空间</p>
 * @method string getTopicName() 获取<p>Topic名称<br>如果是死信消息 isDlqMsg=true</p>
 * @method void setTopicName(string $TopicName) 设置<p>Topic名称<br>如果是死信消息 isDlqMsg=true</p>
 * @method string getMsgId() 获取<p>消息id</p>
 * @method void setMsgId(string $MsgId) 设置<p>消息id</p>
 * @method boolean getIncludeMsgBody() 获取<p>是否包含消息体</p>
 * @method void setIncludeMsgBody(boolean $IncludeMsgBody) 设置<p>是否包含消息体</p>
 * @method boolean getDeadLetterMsg() 获取<p>是否死信消息</p>
 * @method void setDeadLetterMsg(boolean $DeadLetterMsg) 设置<p>是否死信消息</p>
 * @method boolean getQueryRetryMessage() 获取<p>是否为重试消息</p>
 * @method void setQueryRetryMessage(boolean $QueryRetryMessage) 设置<p>是否为重试消息</p>
 * @method string getGroupId() 获取<p>导出重试消息时，对应的消费组名称</p>
 * @method void setGroupId(string $GroupId) 设置<p>导出重试消息时，对应的消费组名称</p>
 */
class ExportRocketMQMessageDetailRequest extends AbstractModel
{
    /**
     * @var string <p>集群id</p>
     */
    public $ClusterId;

    /**
     * @var string <p>应用命名空间</p>
     */
    public $EnvironmentId;

    /**
     * @var string <p>Topic名称<br>如果是死信消息 isDlqMsg=true</p>
     */
    public $TopicName;

    /**
     * @var string <p>消息id</p>
     */
    public $MsgId;

    /**
     * @var boolean <p>是否包含消息体</p>
     */
    public $IncludeMsgBody;

    /**
     * @var boolean <p>是否死信消息</p>
     */
    public $DeadLetterMsg;

    /**
     * @var boolean <p>是否为重试消息</p>
     */
    public $QueryRetryMessage;

    /**
     * @var string <p>导出重试消息时，对应的消费组名称</p>
     */
    public $GroupId;

    /**
     * @param string $ClusterId <p>集群id</p>
     * @param string $EnvironmentId <p>应用命名空间</p>
     * @param string $TopicName <p>Topic名称<br>如果是死信消息 isDlqMsg=true</p>
     * @param string $MsgId <p>消息id</p>
     * @param boolean $IncludeMsgBody <p>是否包含消息体</p>
     * @param boolean $DeadLetterMsg <p>是否死信消息</p>
     * @param boolean $QueryRetryMessage <p>是否为重试消息</p>
     * @param string $GroupId <p>导出重试消息时，对应的消费组名称</p>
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

        if (array_key_exists("IncludeMsgBody",$param) and $param["IncludeMsgBody"] !== null) {
            $this->IncludeMsgBody = $param["IncludeMsgBody"];
        }

        if (array_key_exists("DeadLetterMsg",$param) and $param["DeadLetterMsg"] !== null) {
            $this->DeadLetterMsg = $param["DeadLetterMsg"];
        }

        if (array_key_exists("QueryRetryMessage",$param) and $param["QueryRetryMessage"] !== null) {
            $this->QueryRetryMessage = $param["QueryRetryMessage"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }
    }
}
