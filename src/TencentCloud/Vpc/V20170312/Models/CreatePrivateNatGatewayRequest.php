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
 * CreatePrivateNatGateway请求参数结构体
 *
 * @method string getNatGatewayName() 获取<p>私网网关名称，限制60个字符</p>
 * @method void setNatGatewayName(string $NatGatewayName) 设置<p>私网网关名称，限制60个字符</p>
 * @method string getVpcId() 获取<p>私有网络实例ID。当创建VPC类型私网NAT网关或者专线网关类型私网NAT网关时，此参数必填。</p>
 * @method void setVpcId(string $VpcId) 设置<p>私有网络实例ID。当创建VPC类型私网NAT网关或者专线网关类型私网NAT网关时，此参数必填。</p>
 * @method boolean getCrossDomain() 获取<p>跨域参数。仅当取值为True时，才会支持跨域绑定VPC。</p>
 * @method void setCrossDomain(boolean $CrossDomain) 设置<p>跨域参数。仅当取值为True时，才会支持跨域绑定VPC。</p>
 * @method array getTags() 获取<p>实例标签</p>
 * @method void setTags(array $Tags) 设置<p>实例标签</p>
 * @method boolean getVpcType() 获取<p>VPC类型私网NAT网关。仅当取值为True时，才会创建VPC类型私网NAT网关。</p>
 * @method void setVpcType(boolean $VpcType) 设置<p>VPC类型私网NAT网关。仅当取值为True时，才会创建VPC类型私网NAT网关。</p>
 * @method string getCcnId() 获取<p>云联网类型私网NAT网关需要绑定的云联网实例ID。</p>
 * @method void setCcnId(string $CcnId) 设置<p>云联网类型私网NAT网关需要绑定的云联网实例ID。</p>
 * @method boolean getDeletionProtectionEnabled() 获取<p>私网NAT实例是否开启删除保护</p>
 * @method void setDeletionProtectionEnabled(boolean $DeletionProtectionEnabled) 设置<p>私网NAT实例是否开启删除保护</p>
 * @method string getClientToken() 获取<p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个私网NAT实例。</p><p>入参限制：限制64个字符</p>
 * @method void setClientToken(string $ClientToken) 设置<p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个私网NAT实例。</p><p>入参限制：限制64个字符</p>
 */
class CreatePrivateNatGatewayRequest extends AbstractModel
{
    /**
     * @var string <p>私网网关名称，限制60个字符</p>
     */
    public $NatGatewayName;

    /**
     * @var string <p>私有网络实例ID。当创建VPC类型私网NAT网关或者专线网关类型私网NAT网关时，此参数必填。</p>
     */
    public $VpcId;

    /**
     * @var boolean <p>跨域参数。仅当取值为True时，才会支持跨域绑定VPC。</p>
     */
    public $CrossDomain;

    /**
     * @var array <p>实例标签</p>
     */
    public $Tags;

    /**
     * @var boolean <p>VPC类型私网NAT网关。仅当取值为True时，才会创建VPC类型私网NAT网关。</p>
     */
    public $VpcType;

    /**
     * @var string <p>云联网类型私网NAT网关需要绑定的云联网实例ID。</p>
     */
    public $CcnId;

    /**
     * @var boolean <p>私网NAT实例是否开启删除保护</p>
     */
    public $DeletionProtectionEnabled;

    /**
     * @var string <p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个私网NAT实例。</p><p>入参限制：限制64个字符</p>
     */
    public $ClientToken;

    /**
     * @param string $NatGatewayName <p>私网网关名称，限制60个字符</p>
     * @param string $VpcId <p>私有网络实例ID。当创建VPC类型私网NAT网关或者专线网关类型私网NAT网关时，此参数必填。</p>
     * @param boolean $CrossDomain <p>跨域参数。仅当取值为True时，才会支持跨域绑定VPC。</p>
     * @param array $Tags <p>实例标签</p>
     * @param boolean $VpcType <p>VPC类型私网NAT网关。仅当取值为True时，才会创建VPC类型私网NAT网关。</p>
     * @param string $CcnId <p>云联网类型私网NAT网关需要绑定的云联网实例ID。</p>
     * @param boolean $DeletionProtectionEnabled <p>私网NAT实例是否开启删除保护</p>
     * @param string $ClientToken <p>客户端创建请求的幂等标识，相同账号下使用相同ClientToken和相同请求参数重复请求时，仅创建一个私网NAT实例。</p><p>入参限制：限制64个字符</p>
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

        if (array_key_exists("CrossDomain",$param) and $param["CrossDomain"] !== null) {
            $this->CrossDomain = $param["CrossDomain"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("VpcType",$param) and $param["VpcType"] !== null) {
            $this->VpcType = $param["VpcType"];
        }

        if (array_key_exists("CcnId",$param) and $param["CcnId"] !== null) {
            $this->CcnId = $param["CcnId"];
        }

        if (array_key_exists("DeletionProtectionEnabled",$param) and $param["DeletionProtectionEnabled"] !== null) {
            $this->DeletionProtectionEnabled = $param["DeletionProtectionEnabled"];
        }

        if (array_key_exists("ClientToken",$param) and $param["ClientToken"] !== null) {
            $this->ClientToken = $param["ClientToken"];
        }
    }
}
