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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateDescription请求参数结构体
 *
 * @method string getSecretName() 获取<p>指定需要更新描述信息的凭据名。</p>
 * @method void setSecretName(string $SecretName) 设置<p>指定需要更新描述信息的凭据名。</p>
 * @method string getDescription() 获取<p>新的描述信息，最大长度2048个字节。</p>
 * @method void setDescription(string $Description) 设置<p>新的描述信息，最大长度2048个字节。</p>
 * @method string getOwnerUin() 获取<p>凭据所属腾讯云主账号 UIN。指定其他账号时，更新该账号下凭据的描述信息。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，操作当前账号的凭据；指定其他账号时，需满足集团账号关系、管理角色及权限校验。</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>凭据所属腾讯云主账号 UIN。指定其他账号时，更新该账号下凭据的描述信息。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，操作当前账号的凭据；指定其他账号时，需满足集团账号关系、管理角色及权限校验。</p>
 */
class UpdateDescriptionRequest extends AbstractModel
{
    /**
     * @var string <p>指定需要更新描述信息的凭据名。</p>
     */
    public $SecretName;

    /**
     * @var string <p>新的描述信息，最大长度2048个字节。</p>
     */
    public $Description;

    /**
     * @var string <p>凭据所属腾讯云主账号 UIN。指定其他账号时，更新该账号下凭据的描述信息。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，操作当前账号的凭据；指定其他账号时，需满足集团账号关系、管理角色及权限校验。</p>
     */
    public $OwnerUin;

    /**
     * @param string $SecretName <p>指定需要更新描述信息的凭据名。</p>
     * @param string $Description <p>新的描述信息，最大长度2048个字节。</p>
     * @param string $OwnerUin <p>凭据所属腾讯云主账号 UIN。指定其他账号时，更新该账号下凭据的描述信息。</p><p>参数格式：规范的十进制主账号 UIN 字符串。</p><p>不传或传入当前账号 UIN 时，操作当前账号的凭据；指定其他账号时，需满足集团账号关系、管理角色及权限校验。</p>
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
        if (array_key_exists("SecretName",$param) and $param["SecretName"] !== null) {
            $this->SecretName = $param["SecretName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }
    }
}
