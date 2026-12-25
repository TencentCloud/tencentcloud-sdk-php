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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 预付费纳管节点VPC信息
 *
 * @method string getVpcId() 获取vpc id
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVpcId(string $VpcId) 设置vpc id
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSubnetId() 获取subnet id
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubnetId(string $SubnetId) 设置subnet id
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPrivateIpAddresses() 获取内网IP地址
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPrivateIpAddresses(array $PrivateIpAddresses) 设置内网IP地址
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getAsVpcGateway() 获取是否作为VPC网关
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAsVpcGateway(boolean $AsVpcGateway) 设置是否作为VPC网关
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIpv6AddressCount() 获取ip v6地址数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIpv6AddressCount(integer $Ipv6AddressCount) 设置ip v6地址数
注意：此字段可能返回 null，表示取不到有效值。
 */
class VPCInfo extends AbstractModel
{
    /**
     * @var string vpc id
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VpcId;

    /**
     * @var string subnet id
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubnetId;

    /**
     * @var array 内网IP地址
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PrivateIpAddresses;

    /**
     * @var boolean 是否作为VPC网关
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AsVpcGateway;

    /**
     * @var integer ip v6地址数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ipv6AddressCount;

    /**
     * @param string $VpcId vpc id
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SubnetId subnet id
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $PrivateIpAddresses 内网IP地址
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $AsVpcGateway 是否作为VPC网关
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Ipv6AddressCount ip v6地址数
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("PrivateIpAddresses",$param) and $param["PrivateIpAddresses"] !== null) {
            $this->PrivateIpAddresses = $param["PrivateIpAddresses"];
        }

        if (array_key_exists("AsVpcGateway",$param) and $param["AsVpcGateway"] !== null) {
            $this->AsVpcGateway = $param["AsVpcGateway"];
        }

        if (array_key_exists("Ipv6AddressCount",$param) and $param["Ipv6AddressCount"] !== null) {
            $this->Ipv6AddressCount = $param["Ipv6AddressCount"];
        }
    }
}
