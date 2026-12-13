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
 * 同 UniqKey/MsgId 命中的其它消息项
 *
 * @method string getBody() 获取消息体
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBody(string $Body) 设置消息体
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProperties() 获取详情参数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProperties(string $Properties) 设置详情参数
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProduceTime() 获取生产时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProduceTime(string $ProduceTime) 设置生产时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMsgId() 获取消息ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMsgId(string $MsgId) 设置消息ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProducerAddr() 获取生产者地址
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProducerAddr(string $ProducerAddr) 设置生产者地址
注意：此字段可能返回 null，表示取不到有效值。
 */
class DuplicateMsgItem extends AbstractModel
{
    /**
     * @var string 消息体
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Body;

    /**
     * @var string 详情参数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Properties;

    /**
     * @var string 生产时间
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProduceTime;

    /**
     * @var string 消息ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MsgId;

    /**
     * @var string 生产者地址
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProducerAddr;

    /**
     * @param string $Body 消息体
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Properties 详情参数
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProduceTime 生产时间
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MsgId 消息ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProducerAddr 生产者地址
注意：此字段可能返回 null，表示取不到有效值。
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
    }
}
