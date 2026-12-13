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
 * DescribeRocketMQMsg返回参数结构体
 *
 * @method string getBody() 获取<p>消息体</p>
 * @method void setBody(string $Body) 设置<p>消息体</p>
 * @method string getProperties() 获取<p>详情参数</p>
 * @method void setProperties(string $Properties) 设置<p>详情参数</p>
 * @method string getProduceTime() 获取<p>生产时间</p>
 * @method void setProduceTime(string $ProduceTime) 设置<p>生产时间</p>
 * @method string getMsgId() 获取<p>消息id</p>
 * @method void setMsgId(string $MsgId) 设置<p>消息id</p>
 * @method string getProducerAddr() 获取<p>生产者地址</p>
 * @method void setProducerAddr(string $ProducerAddr) 设置<p>生产者地址</p>
 * @method array getMessageTracks() 获取<p>消费组消费情况列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMessageTracks(array $MessageTracks) 设置<p>消费组消费情况列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getShowTopicName() 获取<p>详情页展示的topic名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setShowTopicName(string $ShowTopicName) 设置<p>详情页展示的topic名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMessageTracksCount() 获取<p>消费组消费情况列表总数</p>
 * @method void setMessageTracksCount(integer $MessageTracksCount) 设置<p>消费组消费情况列表总数</p>
 * @method array getDuplicateMessages() 获取<p>同 UniqKey/MsgId 命中的其它消息列表（不含主消息本身）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDuplicateMessages(array $DuplicateMessages) 设置<p>同 UniqKey/MsgId 命中的其它消息列表（不含主消息本身）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getDuplicateMessagesCount() 获取<p>同 UniqKey/MsgId 命中的其它消息总条数，为 0 时表示没有重复消息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDuplicateMessagesCount(integer $DuplicateMessagesCount) 设置<p>同 UniqKey/MsgId 命中的其它消息总条数，为 0 时表示没有重复消息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeRocketMQMsgResponse extends AbstractModel
{
    /**
     * @var string <p>消息体</p>
     */
    public $Body;

    /**
     * @var string <p>详情参数</p>
     */
    public $Properties;

    /**
     * @var string <p>生产时间</p>
     */
    public $ProduceTime;

    /**
     * @var string <p>消息id</p>
     */
    public $MsgId;

    /**
     * @var string <p>生产者地址</p>
     */
    public $ProducerAddr;

    /**
     * @var array <p>消费组消费情况列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MessageTracks;

    /**
     * @var string <p>详情页展示的topic名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ShowTopicName;

    /**
     * @var integer <p>消费组消费情况列表总数</p>
     */
    public $MessageTracksCount;

    /**
     * @var array <p>同 UniqKey/MsgId 命中的其它消息列表（不含主消息本身）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DuplicateMessages;

    /**
     * @var integer <p>同 UniqKey/MsgId 命中的其它消息总条数，为 0 时表示没有重复消息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DuplicateMessagesCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Body <p>消息体</p>
     * @param string $Properties <p>详情参数</p>
     * @param string $ProduceTime <p>生产时间</p>
     * @param string $MsgId <p>消息id</p>
     * @param string $ProducerAddr <p>生产者地址</p>
     * @param array $MessageTracks <p>消费组消费情况列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ShowTopicName <p>详情页展示的topic名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MessageTracksCount <p>消费组消费情况列表总数</p>
     * @param array $DuplicateMessages <p>同 UniqKey/MsgId 命中的其它消息列表（不含主消息本身）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $DuplicateMessagesCount <p>同 UniqKey/MsgId 命中的其它消息总条数，为 0 时表示没有重复消息</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Body",$param) and $param["Body"] !== null) {
            $this->Body = $param["Body"];
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = $param["Properties"];
        }

        if (array_key_exists("ProduceTime",$param) and $param["ProduceTime"] !== null) {
            $this->ProduceTime = $param["ProduceTime"];
        }

        if (array_key_exists("MsgId",$param) and $param["MsgId"] !== null) {
            $this->MsgId = $param["MsgId"];
        }

        if (array_key_exists("ProducerAddr",$param) and $param["ProducerAddr"] !== null) {
            $this->ProducerAddr = $param["ProducerAddr"];
        }

        if (array_key_exists("MessageTracks",$param) and $param["MessageTracks"] !== null) {
            $this->MessageTracks = [];
            foreach ($param["MessageTracks"] as $key => $value){
                $obj = new RocketMQMessageTrack();
                $obj->deserialize($value);
                array_push($this->MessageTracks, $obj);
            }
        }

        if (array_key_exists("ShowTopicName",$param) and $param["ShowTopicName"] !== null) {
            $this->ShowTopicName = $param["ShowTopicName"];
        }

        if (array_key_exists("MessageTracksCount",$param) and $param["MessageTracksCount"] !== null) {
            $this->MessageTracksCount = $param["MessageTracksCount"];
        }

        if (array_key_exists("DuplicateMessages",$param) and $param["DuplicateMessages"] !== null) {
            $this->DuplicateMessages = [];
            foreach ($param["DuplicateMessages"] as $key => $value){
                $obj = new DuplicateMsgItem();
                $obj->deserialize($value);
                array_push($this->DuplicateMessages, $obj);
            }
        }

        if (array_key_exists("DuplicateMessagesCount",$param) and $param["DuplicateMessagesCount"] !== null) {
            $this->DuplicateMessagesCount = $param["DuplicateMessagesCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
