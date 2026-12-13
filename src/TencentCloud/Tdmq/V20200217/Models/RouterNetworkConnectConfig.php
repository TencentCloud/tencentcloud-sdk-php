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
 * 路由任务源/目标的网络连接配置
 *
 * @method string getNetworkConnectType() 获取<p>网络连接方式。<br>VPC：私有网络<br>PUBLIC：公网<br>VGW：专线</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNetworkConnectType(string $NetworkConnectType) 设置<p>网络连接方式。<br>VPC：私有网络<br>PUBLIC：公网<br>VGW：专线</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVpcId() 获取<p>VPC ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVpcId(string $VpcId) 设置<p>VPC ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSubnetId() 获取<p>子网 ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubnetId(string $SubnetId) 设置<p>子网 ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVgwType() 获取<p>专线类型，网络连接方式为专线时必填。<br>CCN：云联网<br>DCG：专线网关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVgwType(string $VgwType) 设置<p>专线类型，网络连接方式为专线时必填。<br>CCN：云联网<br>DCG：专线网关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExtraNetworkId() 获取<p>云联网 ID 或专线网关 ID，网络连接方式为专线时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExtraNetworkId(string $ExtraNetworkId) 设置<p>云联网 ID 或专线网关 ID，网络连接方式为专线时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class RouterNetworkConnectConfig extends AbstractModel
{
    /**
     * @var string <p>网络连接方式。<br>VPC：私有网络<br>PUBLIC：公网<br>VGW：专线</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NetworkConnectType;

    /**
     * @var string <p>VPC ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VpcId;

    /**
     * @var string <p>子网 ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubnetId;

    /**
     * @var string <p>专线类型，网络连接方式为专线时必填。<br>CCN：云联网<br>DCG：专线网关</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VgwType;

    /**
     * @var string <p>云联网 ID 或专线网关 ID，网络连接方式为专线时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExtraNetworkId;

    /**
     * @param string $NetworkConnectType <p>网络连接方式。<br>VPC：私有网络<br>PUBLIC：公网<br>VGW：专线</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $VpcId <p>VPC ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SubnetId <p>子网 ID，网络连接方式为 VPC 时必填</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $VgwType <p>专线类型，网络连接方式为专线时必填。<br>CCN：云联网<br>DCG：专线网关</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ExtraNetworkId <p>云联网 ID 或专线网关 ID，网络连接方式为专线时必填</p>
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
        if (array_key_exists("NetworkConnectType",$param) and $param["NetworkConnectType"] !== null) {
            $this->NetworkConnectType = $param["NetworkConnectType"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VgwType",$param) and $param["VgwType"] !== null) {
            $this->VgwType = $param["VgwType"];
        }

        if (array_key_exists("ExtraNetworkId",$param) and $param["ExtraNetworkId"] !== null) {
            $this->ExtraNetworkId = $param["ExtraNetworkId"];
        }
    }
}
