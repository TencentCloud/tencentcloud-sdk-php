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
 * 镜像仓库配置
 *
 * @method string getCredentialId() 获取<p>registry 凭证资源 ID，作为唯一 credential 字段</p>
 * @method void setCredentialId(string $CredentialId) 设置<p>registry 凭证资源 ID，作为唯一 credential 字段</p>
 * @method ImageRegistryNetworkConfig getNetworkConfig() 获取<p>registry 只能通过用户 VPC 访问时传入</p>
 * @method void setNetworkConfig(ImageRegistryNetworkConfig $NetworkConfig) 设置<p>registry 只能通过用户 VPC 访问时传入</p>
 */
class ImageRegistryConfig extends AbstractModel
{
    /**
     * @var string <p>registry 凭证资源 ID，作为唯一 credential 字段</p>
     */
    public $CredentialId;

    /**
     * @var ImageRegistryNetworkConfig <p>registry 只能通过用户 VPC 访问时传入</p>
     */
    public $NetworkConfig;

    /**
     * @param string $CredentialId <p>registry 凭证资源 ID，作为唯一 credential 字段</p>
     * @param ImageRegistryNetworkConfig $NetworkConfig <p>registry 只能通过用户 VPC 访问时传入</p>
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
        if (array_key_exists("CredentialId",$param) and $param["CredentialId"] !== null) {
            $this->CredentialId = $param["CredentialId"];
        }

        if (array_key_exists("NetworkConfig",$param) and $param["NetworkConfig"] !== null) {
            $this->NetworkConfig = new ImageRegistryNetworkConfig();
            $this->NetworkConfig->deserialize($param["NetworkConfig"]);
        }
    }
}
