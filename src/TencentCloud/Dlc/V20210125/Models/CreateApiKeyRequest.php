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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateApiKey请求参数结构体
 *
 * @method string getName() 获取<p>API Key 名称</p>
 * @method void setName(string $Name) 设置<p>API Key 名称</p>
 * @method string getServiceId() 获取<p>绑定的推理服务ID（可选，为空表示创建后不绑定任何服务）</p>
 * @method void setServiceId(string $ServiceId) 设置<p>绑定的推理服务ID（可选，为空表示创建后不绑定任何服务）</p>
 * @method string getWorkloadId() 获取<p>负载类型编号</p>
 * @method void setWorkloadId(string $WorkloadId) 设置<p>负载类型编号</p>
 * @method string getPublicKey() 获取<p>lab 公钥</p>
 * @method void setPublicKey(string $PublicKey) 设置<p>lab 公钥</p>
 * @method string getScope() 获取<p>Key 用途。可选值 serve、ssh、dashboard、proxy。不传时按 serve 处理，但不能显式传 null 或空串</p>
 * @method void setScope(string $Scope) 设置<p>Key 用途。可选值 serve、ssh、dashboard、proxy。不传时按 serve 处理，但不能显式传 null 或空串</p>
 */
class CreateApiKeyRequest extends AbstractModel
{
    /**
     * @var string <p>API Key 名称</p>
     */
    public $Name;

    /**
     * @var string <p>绑定的推理服务ID（可选，为空表示创建后不绑定任何服务）</p>
     */
    public $ServiceId;

    /**
     * @var string <p>负载类型编号</p>
     */
    public $WorkloadId;

    /**
     * @var string <p>lab 公钥</p>
     */
    public $PublicKey;

    /**
     * @var string <p>Key 用途。可选值 serve、ssh、dashboard、proxy。不传时按 serve 处理，但不能显式传 null 或空串</p>
     */
    public $Scope;

    /**
     * @param string $Name <p>API Key 名称</p>
     * @param string $ServiceId <p>绑定的推理服务ID（可选，为空表示创建后不绑定任何服务）</p>
     * @param string $WorkloadId <p>负载类型编号</p>
     * @param string $PublicKey <p>lab 公钥</p>
     * @param string $Scope <p>Key 用途。可选值 serve、ssh、dashboard、proxy。不传时按 serve 处理，但不能显式传 null 或空串</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("WorkloadId",$param) and $param["WorkloadId"] !== null) {
            $this->WorkloadId = $param["WorkloadId"];
        }

        if (array_key_exists("PublicKey",$param) and $param["PublicKey"] !== null) {
            $this->PublicKey = $param["PublicKey"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }
    }
}
