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
namespace TencentCloud\Trocket\V20230308\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 消费者客户端
 *
 * @method string getClientId() 获取<p>客户端ID</p>
 * @method void setClientId(string $ClientId) 设置<p>客户端ID</p>
 * @method string getClientAddr() 获取<p>客户端地址</p>
 * @method void setClientAddr(string $ClientAddr) 设置<p>客户端地址</p>
 * @method string getLanguage() 获取<p>客户端SDK语言</p>
 * @method void setLanguage(string $Language) 设置<p>客户端SDK语言</p>
 * @method string getVersion() 获取<p>客户端SDK版本</p>
 * @method void setVersion(string $Version) 设置<p>客户端SDK版本</p>
 * @method integer getConsumerLag() 获取<p>客户端消费堆积</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConsumerLag(integer $ConsumerLag) 设置<p>客户端消费堆积</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getChannelProtocol() 获取<p>消费者客户端类型，枚举值如下：</p><ul><li>grpc：GRPC协议</li><li>remoting：Remoting协议</li><li>http：HTTP协议</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChannelProtocol(string $ChannelProtocol) 设置<p>消费者客户端类型，枚举值如下：</p><ul><li>grpc：GRPC协议</li><li>remoting：Remoting协议</li><li>http：HTTP协议</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getConsumerLabel() 获取<p>开启灰度消费特性后，此值为消费者实例的灰度标签</p><p>参数格式：gray-label</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConsumerLabel(string $ConsumerLabel) 设置<p>开启灰度消费特性后，此值为消费者实例的灰度标签</p><p>参数格式：gray-label</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ConsumerClient extends AbstractModel
{
    /**
     * @var string <p>客户端ID</p>
     */
    public $ClientId;

    /**
     * @var string <p>客户端地址</p>
     */
    public $ClientAddr;

    /**
     * @var string <p>客户端SDK语言</p>
     */
    public $Language;

    /**
     * @var string <p>客户端SDK版本</p>
     */
    public $Version;

    /**
     * @var integer <p>客户端消费堆积</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConsumerLag;

    /**
     * @var string <p>消费者客户端类型，枚举值如下：</p><ul><li>grpc：GRPC协议</li><li>remoting：Remoting协议</li><li>http：HTTP协议</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChannelProtocol;

    /**
     * @var string <p>开启灰度消费特性后，此值为消费者实例的灰度标签</p><p>参数格式：gray-label</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConsumerLabel;

    /**
     * @param string $ClientId <p>客户端ID</p>
     * @param string $ClientAddr <p>客户端地址</p>
     * @param string $Language <p>客户端SDK语言</p>
     * @param string $Version <p>客户端SDK版本</p>
     * @param integer $ConsumerLag <p>客户端消费堆积</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ChannelProtocol <p>消费者客户端类型，枚举值如下：</p><ul><li>grpc：GRPC协议</li><li>remoting：Remoting协议</li><li>http：HTTP协议</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ConsumerLabel <p>开启灰度消费特性后，此值为消费者实例的灰度标签</p><p>参数格式：gray-label</p>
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
        if (array_key_exists("ClientId",$param) and $param["ClientId"] !== null) {
            $this->ClientId = $param["ClientId"];
        }

        if (array_key_exists("ClientAddr",$param) and $param["ClientAddr"] !== null) {
            $this->ClientAddr = $param["ClientAddr"];
        }

        if (array_key_exists("Language",$param) and $param["Language"] !== null) {
            $this->Language = $param["Language"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("ConsumerLag",$param) and $param["ConsumerLag"] !== null) {
            $this->ConsumerLag = $param["ConsumerLag"];
        }

        if (array_key_exists("ChannelProtocol",$param) and $param["ChannelProtocol"] !== null) {
            $this->ChannelProtocol = $param["ChannelProtocol"];
        }

        if (array_key_exists("ConsumerLabel",$param) and $param["ConsumerLabel"] !== null) {
            $this->ConsumerLabel = $param["ConsumerLabel"];
        }
    }
}
