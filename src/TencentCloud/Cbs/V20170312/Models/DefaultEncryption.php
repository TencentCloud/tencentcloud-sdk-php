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
namespace TencentCloud\Cbs\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 本次请求地域（公共参数 Region）的默认加密配置。
 *
 * @method string getKmsKeyId() 获取该地域保存的一段式密钥 ID，不代表密钥当前可用；关闭或云产品默认密钥时为空。
 * @method void setKmsKeyId(string $KmsKeyId) 设置该地域保存的一段式密钥 ID，不代表密钥当前可用；关闭或云产品默认密钥时为空。
 * @method string getState() 获取已保存默认加密为 ENABLED，未保存为 DISABLED。
 * @method void setState(string $State) 设置已保存默认加密为 ENABLED，未保存为 DISABLED。
 */
class DefaultEncryption extends AbstractModel
{
    /**
     * @var string 该地域保存的一段式密钥 ID，不代表密钥当前可用；关闭或云产品默认密钥时为空。
     */
    public $KmsKeyId;

    /**
     * @var string 已保存默认加密为 ENABLED，未保存为 DISABLED。
     */
    public $State;

    /**
     * @param string $KmsKeyId 该地域保存的一段式密钥 ID，不代表密钥当前可用；关闭或云产品默认密钥时为空。
     * @param string $State 已保存默认加密为 ENABLED，未保存为 DISABLED。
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
        if (array_key_exists("KmsKeyId",$param) and $param["KmsKeyId"] !== null) {
            $this->KmsKeyId = $param["KmsKeyId"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }
    }
}
