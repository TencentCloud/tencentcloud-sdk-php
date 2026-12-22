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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 镜像仓库网络配置
 *
 * @method string getVpcId() 获取<p>镜像仓库所在vpc，ImageRegistryNetworkConfig 非空时必填</p>
 * @method void setVpcId(string $VpcId) 设置<p>镜像仓库所在vpc，ImageRegistryNetworkConfig 非空时必填</p>
 * @method string getSubnetId() 获取<p>镜像仓库所在subnet，ImageRegistryNetworkConfig 非空时必填</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>镜像仓库所在subnet，ImageRegistryNetworkConfig 非空时必填</p>
 * @method string getSecurityGroupId() 获取<p>可以访问镜像仓库的安全组，ImageRegistryNetworkConfig 非空时必填</p>
 * @method void setSecurityGroupId(string $SecurityGroupId) 设置<p>可以访问镜像仓库的安全组，ImageRegistryNetworkConfig 非空时必填</p>
 */
class ImageRegistryNetworkConfig extends AbstractModel
{
    /**
     * @var string <p>镜像仓库所在vpc，ImageRegistryNetworkConfig 非空时必填</p>
     */
    public $VpcId;

    /**
     * @var string <p>镜像仓库所在subnet，ImageRegistryNetworkConfig 非空时必填</p>
     */
    public $SubnetId;

    /**
     * @var string <p>可以访问镜像仓库的安全组，ImageRegistryNetworkConfig 非空时必填</p>
     */
    public $SecurityGroupId;

    /**
     * @param string $VpcId <p>镜像仓库所在vpc，ImageRegistryNetworkConfig 非空时必填</p>
     * @param string $SubnetId <p>镜像仓库所在subnet，ImageRegistryNetworkConfig 非空时必填</p>
     * @param string $SecurityGroupId <p>可以访问镜像仓库的安全组，ImageRegistryNetworkConfig 非空时必填</p>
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

        if (array_key_exists("SecurityGroupId",$param) and $param["SecurityGroupId"] !== null) {
            $this->SecurityGroupId = $param["SecurityGroupId"];
        }
    }
}
