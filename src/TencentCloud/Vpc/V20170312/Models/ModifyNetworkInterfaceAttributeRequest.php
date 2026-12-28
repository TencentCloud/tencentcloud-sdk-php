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
namespace TencentCloud\Vpc\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyNetworkInterfaceAttribute请求参数结构体
 *
 * @method string getNetworkInterfaceId() 获取<p>弹性网卡实例ID，例如：eni-pxir56ns。可通过<a href="https://cloud.tencent.com/document/product/215/15817">DescribeNetworkInterfaces</a>接口获取。</p>
 * @method void setNetworkInterfaceId(string $NetworkInterfaceId) 设置<p>弹性网卡实例ID，例如：eni-pxir56ns。可通过<a href="https://cloud.tencent.com/document/product/215/15817">DescribeNetworkInterfaces</a>接口获取。</p>
 * @method string getNetworkInterfaceName() 获取<p>弹性网卡名称，最大长度不能超过60个字节。</p>
 * @method void setNetworkInterfaceName(string $NetworkInterfaceName) 设置<p>弹性网卡名称，最大长度不能超过60个字节。</p>
 * @method string getNetworkInterfaceDescription() 获取<p>弹性网卡描述，可任意命名，但不得超过60个字符。</p>
 * @method void setNetworkInterfaceDescription(string $NetworkInterfaceDescription) 设置<p>弹性网卡描述，可任意命名，但不得超过60个字符。</p>
 * @method array getSecurityGroupIds() 获取<p>指定绑定的安全组，例如:[&#39;sg-1dd51d&#39;]。可通过<a href="https://cloud.tencent.com/document/product/215/15808">DescribeSecurityGroups</a>接口获取。</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>指定绑定的安全组，例如:[&#39;sg-1dd51d&#39;]。可通过<a href="https://cloud.tencent.com/document/product/215/15808">DescribeSecurityGroups</a>接口获取。</p>
 * @method string getTrunkingFlag() 获取<p>网卡trunking模式设置，Enable-开启，Disable--关闭，默认关闭。</p>
 * @method void setTrunkingFlag(string $TrunkingFlag) 设置<p>网卡trunking模式设置，Enable-开启，Disable--关闭，默认关闭。</p>
 * @method ConnectionTrackingSpecification getConnectionTrackingSpecification() 获取<p>连接跟踪超时时间配置，单位：秒。</p><p>只修改结构体内填写的字段，未填写的字段保持原值不变。</p>
 * @method void setConnectionTrackingSpecification(ConnectionTrackingSpecification $ConnectionTrackingSpecification) 设置<p>连接跟踪超时时间配置，单位：秒。</p><p>只修改结构体内填写的字段，未填写的字段保持原值不变。</p>
 */
class ModifyNetworkInterfaceAttributeRequest extends AbstractModel
{
    /**
     * @var string <p>弹性网卡实例ID，例如：eni-pxir56ns。可通过<a href="https://cloud.tencent.com/document/product/215/15817">DescribeNetworkInterfaces</a>接口获取。</p>
     */
    public $NetworkInterfaceId;

    /**
     * @var string <p>弹性网卡名称，最大长度不能超过60个字节。</p>
     */
    public $NetworkInterfaceName;

    /**
     * @var string <p>弹性网卡描述，可任意命名，但不得超过60个字符。</p>
     */
    public $NetworkInterfaceDescription;

    /**
     * @var array <p>指定绑定的安全组，例如:[&#39;sg-1dd51d&#39;]。可通过<a href="https://cloud.tencent.com/document/product/215/15808">DescribeSecurityGroups</a>接口获取。</p>
     */
    public $SecurityGroupIds;

    /**
     * @var string <p>网卡trunking模式设置，Enable-开启，Disable--关闭，默认关闭。</p>
     */
    public $TrunkingFlag;

    /**
     * @var ConnectionTrackingSpecification <p>连接跟踪超时时间配置，单位：秒。</p><p>只修改结构体内填写的字段，未填写的字段保持原值不变。</p>
     */
    public $ConnectionTrackingSpecification;

    /**
     * @param string $NetworkInterfaceId <p>弹性网卡实例ID，例如：eni-pxir56ns。可通过<a href="https://cloud.tencent.com/document/product/215/15817">DescribeNetworkInterfaces</a>接口获取。</p>
     * @param string $NetworkInterfaceName <p>弹性网卡名称，最大长度不能超过60个字节。</p>
     * @param string $NetworkInterfaceDescription <p>弹性网卡描述，可任意命名，但不得超过60个字符。</p>
     * @param array $SecurityGroupIds <p>指定绑定的安全组，例如:[&#39;sg-1dd51d&#39;]。可通过<a href="https://cloud.tencent.com/document/product/215/15808">DescribeSecurityGroups</a>接口获取。</p>
     * @param string $TrunkingFlag <p>网卡trunking模式设置，Enable-开启，Disable--关闭，默认关闭。</p>
     * @param ConnectionTrackingSpecification $ConnectionTrackingSpecification <p>连接跟踪超时时间配置，单位：秒。</p><p>只修改结构体内填写的字段，未填写的字段保持原值不变。</p>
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
        if (array_key_exists("NetworkInterfaceId",$param) and $param["NetworkInterfaceId"] !== null) {
            $this->NetworkInterfaceId = $param["NetworkInterfaceId"];
        }

        if (array_key_exists("NetworkInterfaceName",$param) and $param["NetworkInterfaceName"] !== null) {
            $this->NetworkInterfaceName = $param["NetworkInterfaceName"];
        }

        if (array_key_exists("NetworkInterfaceDescription",$param) and $param["NetworkInterfaceDescription"] !== null) {
            $this->NetworkInterfaceDescription = $param["NetworkInterfaceDescription"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("TrunkingFlag",$param) and $param["TrunkingFlag"] !== null) {
            $this->TrunkingFlag = $param["TrunkingFlag"];
        }

        if (array_key_exists("ConnectionTrackingSpecification",$param) and $param["ConnectionTrackingSpecification"] !== null) {
            $this->ConnectionTrackingSpecification = new ConnectionTrackingSpecification();
            $this->ConnectionTrackingSpecification->deserialize($param["ConnectionTrackingSpecification"]);
        }
    }
}
