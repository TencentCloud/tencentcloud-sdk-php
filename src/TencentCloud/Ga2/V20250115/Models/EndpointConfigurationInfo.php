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
namespace TencentCloud\Ga2\V20250115\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 终端节点配置
 *
 * @method string getEndpointType() 获取<p>终端节点服务类型。</p><p>枚举值：</p><ul><li>CustomDomain： 自定义域名。</li><li>CustomPublicIp： 自定义公网IP。</li><li>VpcPrivateIp： 自定义私网IP。</li><li>CVM： 云服务器。</li><li>ENI： 弹性网卡。</li><li>CLB： 负载均衡。</li><li>COS： 对象存储。</li></ul>
 * @method void setEndpointType(string $EndpointType) 设置<p>终端节点服务类型。</p><p>枚举值：</p><ul><li>CustomDomain： 自定义域名。</li><li>CustomPublicIp： 自定义公网IP。</li><li>VpcPrivateIp： 自定义私网IP。</li><li>CVM： 云服务器。</li><li>ENI： 弹性网卡。</li><li>CLB： 负载均衡。</li><li>COS： 对象存储。</li></ul>
 * @method string getEndpointService() 获取<p>域名。</p>
 * @method void setEndpointService(string $EndpointService) 设置<p>域名。</p>
 * @method integer getWeight() 获取<p>权重。</p>
 * @method void setWeight(integer $Weight) 设置<p>权重。</p>
 * @method string getEndpointPrivateAddress() 获取<p>内网IP地址/域名</p>
 * @method void setEndpointPrivateAddress(string $EndpointPrivateAddress) 设置<p>内网IP地址/域名</p>
 * @method string getVpcId() 获取<p>VPC实例ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>VPC实例ID</p>
 * @method string getSubnetId() 获取<p>VPC子网ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>VPC子网ID</p>
 */
class EndpointConfigurationInfo extends AbstractModel
{
    /**
     * @var string <p>终端节点服务类型。</p><p>枚举值：</p><ul><li>CustomDomain： 自定义域名。</li><li>CustomPublicIp： 自定义公网IP。</li><li>VpcPrivateIp： 自定义私网IP。</li><li>CVM： 云服务器。</li><li>ENI： 弹性网卡。</li><li>CLB： 负载均衡。</li><li>COS： 对象存储。</li></ul>
     */
    public $EndpointType;

    /**
     * @var string <p>域名。</p>
     */
    public $EndpointService;

    /**
     * @var integer <p>权重。</p>
     */
    public $Weight;

    /**
     * @var string <p>内网IP地址/域名</p>
     */
    public $EndpointPrivateAddress;

    /**
     * @var string <p>VPC实例ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>VPC子网ID</p>
     */
    public $SubnetId;

    /**
     * @param string $EndpointType <p>终端节点服务类型。</p><p>枚举值：</p><ul><li>CustomDomain： 自定义域名。</li><li>CustomPublicIp： 自定义公网IP。</li><li>VpcPrivateIp： 自定义私网IP。</li><li>CVM： 云服务器。</li><li>ENI： 弹性网卡。</li><li>CLB： 负载均衡。</li><li>COS： 对象存储。</li></ul>
     * @param string $EndpointService <p>域名。</p>
     * @param integer $Weight <p>权重。</p>
     * @param string $EndpointPrivateAddress <p>内网IP地址/域名</p>
     * @param string $VpcId <p>VPC实例ID</p>
     * @param string $SubnetId <p>VPC子网ID</p>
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
        if (array_key_exists("EndpointType",$param) and $param["EndpointType"] !== null) {
            $this->EndpointType = $param["EndpointType"];
        }

        if (array_key_exists("EndpointService",$param) and $param["EndpointService"] !== null) {
            $this->EndpointService = $param["EndpointService"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("EndpointPrivateAddress",$param) and $param["EndpointPrivateAddress"] !== null) {
            $this->EndpointPrivateAddress = $param["EndpointPrivateAddress"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }
    }
}
