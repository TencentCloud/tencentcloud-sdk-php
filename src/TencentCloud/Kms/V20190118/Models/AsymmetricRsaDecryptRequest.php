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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AsymmetricRsaDecrypt请求参数结构体
 *
 * @method string getKeyId() 获取<p>CMK的唯一标识</p>
 * @method void setKeyId(string $KeyId) 设置<p>CMK的唯一标识</p>
 * @method string getCiphertext() 获取<p>使用PublicKey加密的密文，Base64编码</p>
 * @method void setCiphertext(string $Ciphertext) 设置<p>使用PublicKey加密的密文，Base64编码</p>
 * @method string getAlgorithm() 获取<p>在使用公钥加密时对应的算法：当前支持RSAES_PKCS1_V1_5、RSAES_OAEP_SHA_1、RSAES_OAEP_SHA_256</p>
 * @method void setAlgorithm(string $Algorithm) 设置<p>在使用公钥加密时对应的算法：当前支持RSAES_PKCS1_V1_5、RSAES_OAEP_SHA_1、RSAES_OAEP_SHA_256</p>
 */
class AsymmetricRsaDecryptRequest extends AbstractModel
{
    /**
     * @var string <p>CMK的唯一标识</p>
     */
    public $KeyId;

    /**
     * @var string <p>使用PublicKey加密的密文，Base64编码</p>
     */
    public $Ciphertext;

    /**
     * @var string <p>在使用公钥加密时对应的算法：当前支持RSAES_PKCS1_V1_5、RSAES_OAEP_SHA_1、RSAES_OAEP_SHA_256</p>
     */
    public $Algorithm;

    /**
     * @param string $KeyId <p>CMK的唯一标识</p>
     * @param string $Ciphertext <p>使用PublicKey加密的密文，Base64编码</p>
     * @param string $Algorithm <p>在使用公钥加密时对应的算法：当前支持RSAES_PKCS1_V1_5、RSAES_OAEP_SHA_1、RSAES_OAEP_SHA_256</p>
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
        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("Ciphertext",$param) and $param["Ciphertext"] !== null) {
            $this->Ciphertext = $param["Ciphertext"];
        }

        if (array_key_exists("Algorithm",$param) and $param["Algorithm"] !== null) {
            $this->Algorithm = $param["Algorithm"];
        }
    }
}
