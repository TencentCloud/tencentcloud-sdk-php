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
 * 开启或更换当前地域的默认加密密钥。空串或空对象表示云产品默认密钥，非空为自定义密钥。
 *
 * @method string getKmsKeyId() 获取<p>为空表示云产品默认密钥，非空为当前地域的自定义密钥 ID；</p>
 * @method void setKmsKeyId(string $KmsKeyId) 设置<p>为空表示云产品默认密钥，非空为当前地域的自定义密钥 ID；</p>
 */
class DefaultEncryptionInput extends AbstractModel
{
    /**
     * @var string <p>为空表示云产品默认密钥，非空为当前地域的自定义密钥 ID；</p>
     */
    public $KmsKeyId;

    /**
     * @param string $KmsKeyId <p>为空表示云产品默认密钥，非空为当前地域的自定义密钥 ID；</p>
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
    }
}
