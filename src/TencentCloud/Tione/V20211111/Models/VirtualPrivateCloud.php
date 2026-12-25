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
 * 私有网络相关信息配置
 *
 * @method string getVpcId() 获取<p>vpcid</p>
 * @method void setVpcId(string $VpcId) 设置<p>vpcid</p>
 * @method string getSubnetId() 获取<p>子网id</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网id</p>
 * @method boolean getAsVpcGateway() 获取<p>是否是VpcGateway</p>
 * @method void setAsVpcGateway(boolean $AsVpcGateway) 设置<p>是否是VpcGateway</p>
 * @method array getPrivateIpAddresses() 获取<p>ip</p>
 * @method void setPrivateIpAddresses(array $PrivateIpAddresses) 设置<p>ip</p>
 * @method integer getIpv6AddressCount() 获取<p>0</p>
 * @method void setIpv6AddressCount(integer $Ipv6AddressCount) 设置<p>0</p>
 */
class VirtualPrivateCloud extends AbstractModel
{
    /**
     * @var string <p>vpcid</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网id</p>
     */
    public $SubnetId;

    /**
     * @var boolean <p>是否是VpcGateway</p>
     */
    public $AsVpcGateway;

    /**
     * @var array <p>ip</p>
     */
    public $PrivateIpAddresses;

    /**
     * @var integer <p>0</p>
     */
    public $Ipv6AddressCount;

    /**
     * @param string $VpcId <p>vpcid</p>
     * @param string $SubnetId <p>子网id</p>
     * @param boolean $AsVpcGateway <p>是否是VpcGateway</p>
     * @param array $PrivateIpAddresses <p>ip</p>
     * @param integer $Ipv6AddressCount <p>0</p>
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

        if (array_key_exists("AsVpcGateway",$param) and $param["AsVpcGateway"] !== null) {
            $this->AsVpcGateway = $param["AsVpcGateway"];
        }

        if (array_key_exists("PrivateIpAddresses",$param) and $param["PrivateIpAddresses"] !== null) {
            $this->PrivateIpAddresses = $param["PrivateIpAddresses"];
        }

        if (array_key_exists("Ipv6AddressCount",$param) and $param["Ipv6AddressCount"] !== null) {
            $this->Ipv6AddressCount = $param["Ipv6AddressCount"];
        }
    }
}
