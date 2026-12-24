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
 * CreateNatGateway请求参数结构体
 *
 * @method string getNatGatewayName() 获取<p>NAT网关名称，限制60字符</p>
 * @method void setNatGatewayName(string $NatGatewayName) 设置<p>NAT网关名称，限制60字符</p>
 * @method string getVpcId() 获取<p>VPC实例ID。可通过DescribeVpcs接口返回值中的VpcId获取。</p>
 * @method void setVpcId(string $VpcId) 设置<p>VPC实例ID。可通过DescribeVpcs接口返回值中的VpcId获取。</p>
 * @method integer getInternetMaxBandwidthOut() 获取<p>NAT网关最大外网出带宽(单位：Mbps)，支持的参数值：20, 50, 100, 200, 500, 1000, 2000, 5000，默认: 100Mbps。  当以下NatProductVersion参数值为2即标准型时，此参数无需填写，默认为5000Mbps。</p>
 * @method void setInternetMaxBandwidthOut(integer $InternetMaxBandwidthOut) 设置<p>NAT网关最大外网出带宽(单位：Mbps)，支持的参数值：20, 50, 100, 200, 500, 1000, 2000, 5000，默认: 100Mbps。  当以下NatProductVersion参数值为2即标准型时，此参数无需填写，默认为5000Mbps。</p>
 * @method integer getMaxConcurrentConnection() 获取<p>NAT网关并发连接数上限，支持参数值：1000000、3000000、10000000，默认值为1000000。 当NatProductVersion参数值为2即标准型时，此参数无需填写，默认为2000000。</p>
 * @method void setMaxConcurrentConnection(integer $MaxConcurrentConnection) 设置<p>NAT网关并发连接数上限，支持参数值：1000000、3000000、10000000，默认值为1000000。 当NatProductVersion参数值为2即标准型时，此参数无需填写，默认为2000000。</p>
 * @method integer getAddressCount() 获取<p>新建弹性公网IP个数，系统会按您的要求创建对应数量的弹性公网IP，其中AddressCount和PublicAddresses两个参数至少填写一个。</p>
 * @method void setAddressCount(integer $AddressCount) 设置<p>新建弹性公网IP个数，系统会按您的要求创建对应数量的弹性公网IP，其中AddressCount和PublicAddresses两个参数至少填写一个。</p>
 * @method array getPublicIpAddresses() 获取<p>绑定NAT网关的已有弹性公网IP数组，其中AddressCount和PublicAddresses两个参数至少填写一个。 示例值：[&quot;139.199.232.119&quot;]</p>
 * @method void setPublicIpAddresses(array $PublicIpAddresses) 设置<p>绑定NAT网关的已有弹性公网IP数组，其中AddressCount和PublicAddresses两个参数至少填写一个。 示例值：[&quot;139.199.232.119&quot;]</p>
 * @method string getZone() 获取<p>可用区，形如：<code>ap-guangzhou-1</code>。</p>
 * @method void setZone(string $Zone) 设置<p>可用区，形如：<code>ap-guangzhou-1</code>。</p>
 * @method array getTags() 获取<p>指定绑定的标签列表，例如：[{&quot;Key&quot;: &quot;city&quot;, &quot;Value&quot;: &quot;shanghai&quot;}]</p>
 * @method void setTags(array $Tags) 设置<p>指定绑定的标签列表，例如：[{&quot;Key&quot;: &quot;city&quot;, &quot;Value&quot;: &quot;shanghai&quot;}]</p>
 * @method string getSubnetId() 获取<p>NAT网关所属子网，已废弃</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>NAT网关所属子网，已废弃</p>
 * @method integer getStockPublicIpAddressesBandwidthOut() 获取<p>绑定NAT网关的弹性公网IP带宽值（单位：Mbps）。不填写此参数时：则该参数默认为弹性公网IP的带宽值，部分用户默认为该用户类型的弹性公网IP的带宽上限。</p>
 * @method void setStockPublicIpAddressesBandwidthOut(integer $StockPublicIpAddressesBandwidthOut) 设置<p>绑定NAT网关的弹性公网IP带宽值（单位：Mbps）。不填写此参数时：则该参数默认为弹性公网IP的带宽值，部分用户默认为该用户类型的弹性公网IP的带宽上限。</p>
 * @method integer getPublicIpAddressesBandwidthOut() 获取<p>需要申请公网IP带宽大小（单位Mbps），默认为当前用户类型所能使用的最大值。</p>
 * @method void setPublicIpAddressesBandwidthOut(integer $PublicIpAddressesBandwidthOut) 设置<p>需要申请公网IP带宽大小（单位Mbps），默认为当前用户类型所能使用的最大值。</p>
 * @method boolean getPublicIpFromSameZone() 获取<p>公网IP是否强制与NAT网关来自同可用区，true表示需要与NAT网关同可用区；false表示可与NAT网关不是同一个可用区。此参数只有当参数Zone存在时才能生效。</p>
 * @method void setPublicIpFromSameZone(boolean $PublicIpFromSameZone) 设置<p>公网IP是否强制与NAT网关来自同可用区，true表示需要与NAT网关同可用区；false表示可与NAT网关不是同一个可用区。此参数只有当参数Zone存在时才能生效。</p>
 * @method integer getNatProductVersion() 获取<p>NAT网关类型，1表示传统型NAT网关，2表示标准型NAT网关，默认值是1。</p>
 * @method void setNatProductVersion(integer $NatProductVersion) 设置<p>NAT网关类型，1表示传统型NAT网关，2表示标准型NAT网关，默认值是1。</p>
 * @method boolean getDeletionProtectionEnabled() 获取<p>NAT实例是否开启删除保护</p>
 * @method void setDeletionProtectionEnabled(boolean $DeletionProtectionEnabled) 设置<p>NAT实例是否开启删除保护</p>
 * @method string getExclusiveType() 获取<p>独享实例规格。取值范围：ExclusiveSmall/ExclusiveMedium1/ExclusiveLarge1</p>
 * @method void setExclusiveType(string $ExclusiveType) 设置<p>独享实例规格。取值范围：ExclusiveSmall/ExclusiveMedium1/ExclusiveLarge1</p>
 * @method string getClientToken() 获取<p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个NAT实例。</p><p>入参限制：限制64个字符</p>
 * @method void setClientToken(string $ClientToken) 设置<p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个NAT实例。</p><p>入参限制：限制64个字符</p>
 */
class CreateNatGatewayRequest extends AbstractModel
{
    /**
     * @var string <p>NAT网关名称，限制60字符</p>
     */
    public $NatGatewayName;

    /**
     * @var string <p>VPC实例ID。可通过DescribeVpcs接口返回值中的VpcId获取。</p>
     */
    public $VpcId;

    /**
     * @var integer <p>NAT网关最大外网出带宽(单位：Mbps)，支持的参数值：20, 50, 100, 200, 500, 1000, 2000, 5000，默认: 100Mbps。  当以下NatProductVersion参数值为2即标准型时，此参数无需填写，默认为5000Mbps。</p>
     */
    public $InternetMaxBandwidthOut;

    /**
     * @var integer <p>NAT网关并发连接数上限，支持参数值：1000000、3000000、10000000，默认值为1000000。 当NatProductVersion参数值为2即标准型时，此参数无需填写，默认为2000000。</p>
     */
    public $MaxConcurrentConnection;

    /**
     * @var integer <p>新建弹性公网IP个数，系统会按您的要求创建对应数量的弹性公网IP，其中AddressCount和PublicAddresses两个参数至少填写一个。</p>
     */
    public $AddressCount;

    /**
     * @var array <p>绑定NAT网关的已有弹性公网IP数组，其中AddressCount和PublicAddresses两个参数至少填写一个。 示例值：[&quot;139.199.232.119&quot;]</p>
     */
    public $PublicIpAddresses;

    /**
     * @var string <p>可用区，形如：<code>ap-guangzhou-1</code>。</p>
     */
    public $Zone;

    /**
     * @var array <p>指定绑定的标签列表，例如：[{&quot;Key&quot;: &quot;city&quot;, &quot;Value&quot;: &quot;shanghai&quot;}]</p>
     */
    public $Tags;

    /**
     * @var string <p>NAT网关所属子网，已废弃</p>
     * @deprecated
     */
    public $SubnetId;

    /**
     * @var integer <p>绑定NAT网关的弹性公网IP带宽值（单位：Mbps）。不填写此参数时：则该参数默认为弹性公网IP的带宽值，部分用户默认为该用户类型的弹性公网IP的带宽上限。</p>
     */
    public $StockPublicIpAddressesBandwidthOut;

    /**
     * @var integer <p>需要申请公网IP带宽大小（单位Mbps），默认为当前用户类型所能使用的最大值。</p>
     */
    public $PublicIpAddressesBandwidthOut;

    /**
     * @var boolean <p>公网IP是否强制与NAT网关来自同可用区，true表示需要与NAT网关同可用区；false表示可与NAT网关不是同一个可用区。此参数只有当参数Zone存在时才能生效。</p>
     */
    public $PublicIpFromSameZone;

    /**
     * @var integer <p>NAT网关类型，1表示传统型NAT网关，2表示标准型NAT网关，默认值是1。</p>
     */
    public $NatProductVersion;

    /**
     * @var boolean <p>NAT实例是否开启删除保护</p>
     */
    public $DeletionProtectionEnabled;

    /**
     * @var string <p>独享实例规格。取值范围：ExclusiveSmall/ExclusiveMedium1/ExclusiveLarge1</p>
     */
    public $ExclusiveType;

    /**
     * @var string <p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个NAT实例。</p><p>入参限制：限制64个字符</p>
     */
    public $ClientToken;

    /**
     * @param string $NatGatewayName <p>NAT网关名称，限制60字符</p>
     * @param string $VpcId <p>VPC实例ID。可通过DescribeVpcs接口返回值中的VpcId获取。</p>
     * @param integer $InternetMaxBandwidthOut <p>NAT网关最大外网出带宽(单位：Mbps)，支持的参数值：20, 50, 100, 200, 500, 1000, 2000, 5000，默认: 100Mbps。  当以下NatProductVersion参数值为2即标准型时，此参数无需填写，默认为5000Mbps。</p>
     * @param integer $MaxConcurrentConnection <p>NAT网关并发连接数上限，支持参数值：1000000、3000000、10000000，默认值为1000000。 当NatProductVersion参数值为2即标准型时，此参数无需填写，默认为2000000。</p>
     * @param integer $AddressCount <p>新建弹性公网IP个数，系统会按您的要求创建对应数量的弹性公网IP，其中AddressCount和PublicAddresses两个参数至少填写一个。</p>
     * @param array $PublicIpAddresses <p>绑定NAT网关的已有弹性公网IP数组，其中AddressCount和PublicAddresses两个参数至少填写一个。 示例值：[&quot;139.199.232.119&quot;]</p>
     * @param string $Zone <p>可用区，形如：<code>ap-guangzhou-1</code>。</p>
     * @param array $Tags <p>指定绑定的标签列表，例如：[{&quot;Key&quot;: &quot;city&quot;, &quot;Value&quot;: &quot;shanghai&quot;}]</p>
     * @param string $SubnetId <p>NAT网关所属子网，已废弃</p>
     * @param integer $StockPublicIpAddressesBandwidthOut <p>绑定NAT网关的弹性公网IP带宽值（单位：Mbps）。不填写此参数时：则该参数默认为弹性公网IP的带宽值，部分用户默认为该用户类型的弹性公网IP的带宽上限。</p>
     * @param integer $PublicIpAddressesBandwidthOut <p>需要申请公网IP带宽大小（单位Mbps），默认为当前用户类型所能使用的最大值。</p>
     * @param boolean $PublicIpFromSameZone <p>公网IP是否强制与NAT网关来自同可用区，true表示需要与NAT网关同可用区；false表示可与NAT网关不是同一个可用区。此参数只有当参数Zone存在时才能生效。</p>
     * @param integer $NatProductVersion <p>NAT网关类型，1表示传统型NAT网关，2表示标准型NAT网关，默认值是1。</p>
     * @param boolean $DeletionProtectionEnabled <p>NAT实例是否开启删除保护</p>
     * @param string $ExclusiveType <p>独享实例规格。取值范围：ExclusiveSmall/ExclusiveMedium1/ExclusiveLarge1</p>
     * @param string $ClientToken <p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个NAT实例。</p><p>入参限制：限制64个字符</p>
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
        if (array_key_exists("NatGatewayName",$param) and $param["NatGatewayName"] !== null) {
            $this->NatGatewayName = $param["NatGatewayName"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("InternetMaxBandwidthOut",$param) and $param["InternetMaxBandwidthOut"] !== null) {
            $this->InternetMaxBandwidthOut = $param["InternetMaxBandwidthOut"];
        }

        if (array_key_exists("MaxConcurrentConnection",$param) and $param["MaxConcurrentConnection"] !== null) {
            $this->MaxConcurrentConnection = $param["MaxConcurrentConnection"];
        }

        if (array_key_exists("AddressCount",$param) and $param["AddressCount"] !== null) {
            $this->AddressCount = $param["AddressCount"];
        }

        if (array_key_exists("PublicIpAddresses",$param) and $param["PublicIpAddresses"] !== null) {
            $this->PublicIpAddresses = $param["PublicIpAddresses"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("StockPublicIpAddressesBandwidthOut",$param) and $param["StockPublicIpAddressesBandwidthOut"] !== null) {
            $this->StockPublicIpAddressesBandwidthOut = $param["StockPublicIpAddressesBandwidthOut"];
        }

        if (array_key_exists("PublicIpAddressesBandwidthOut",$param) and $param["PublicIpAddressesBandwidthOut"] !== null) {
            $this->PublicIpAddressesBandwidthOut = $param["PublicIpAddressesBandwidthOut"];
        }

        if (array_key_exists("PublicIpFromSameZone",$param) and $param["PublicIpFromSameZone"] !== null) {
            $this->PublicIpFromSameZone = $param["PublicIpFromSameZone"];
        }

        if (array_key_exists("NatProductVersion",$param) and $param["NatProductVersion"] !== null) {
            $this->NatProductVersion = $param["NatProductVersion"];
        }

        if (array_key_exists("DeletionProtectionEnabled",$param) and $param["DeletionProtectionEnabled"] !== null) {
            $this->DeletionProtectionEnabled = $param["DeletionProtectionEnabled"];
        }

        if (array_key_exists("ExclusiveType",$param) and $param["ExclusiveType"] !== null) {
            $this->ExclusiveType = $param["ExclusiveType"];
        }

        if (array_key_exists("ClientToken",$param) and $param["ClientToken"] !== null) {
            $this->ClientToken = $param["ClientToken"];
        }
    }
}
