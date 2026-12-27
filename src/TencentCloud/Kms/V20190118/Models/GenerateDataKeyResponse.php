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
 * GenerateDataKey返回参数结构体
 *
 * @method string getKeyId() 获取<p>CMK的全局唯一标识</p>
 * @method void setKeyId(string $KeyId) 设置<p>CMK的全局唯一标识</p>
 * @method string getPlaintext() 获取<p>若调用时未提供 EncryptionPublicKey，该字段值为生成的数据密钥 DataKey 的 Base64 编码的明文，需进行 Base64 解码以获取 DataKey 明文；若调用时提供了RSA或者SM2的 EncryptionPublicKey，则该字段值为使用 EncryptionPublicKey 公钥进行非对称加密后的 Base64 编码的密文。需在 Base64 解码后，使用用户上传的公钥对应的私钥进行进一步解密，以获取 DataKey 明文；如果EncryptionPublicKey 是 ML-KEM 算法公钥，客户端须先执行标准 Base64 解码，并按以下格式拆分：<br>wrapped   = Base64Decode(Plaintext)<br>wrapped   = nonce[12] || ciphertext || tag[16]<br>nonce       = wrapped[0:12]<br>ciphertext = wrapped[12:-16]<br>tag            = wrapped[-16:]</p><p>最后使用 KemKdf 派生的 KEK（派生方法详见KemKdf字段描述）和计算的 AAD （派生方法详见DekWrapAlgorithm字段描述中AAD计算方法）执行认证解密：<br>DEK = GCM-Decrypt(<br>    algorithm  = AES-256 或 SM4,<br>    key        = KEK,<br>    nonce      = nonce,<br>    ciphertext = ciphertext,<br>    tag        = tag,<br>    aad        = AAD<br>)<br>AES-GCM 和 SM4-GCM 均不使用填充。认证失败时必须终止处理，不得忽略 AAD 重试或使用未认证的输出。</p>
 * @method void setPlaintext(string $Plaintext) 设置<p>若调用时未提供 EncryptionPublicKey，该字段值为生成的数据密钥 DataKey 的 Base64 编码的明文，需进行 Base64 解码以获取 DataKey 明文；若调用时提供了RSA或者SM2的 EncryptionPublicKey，则该字段值为使用 EncryptionPublicKey 公钥进行非对称加密后的 Base64 编码的密文。需在 Base64 解码后，使用用户上传的公钥对应的私钥进行进一步解密，以获取 DataKey 明文；如果EncryptionPublicKey 是 ML-KEM 算法公钥，客户端须先执行标准 Base64 解码，并按以下格式拆分：<br>wrapped   = Base64Decode(Plaintext)<br>wrapped   = nonce[12] || ciphertext || tag[16]<br>nonce       = wrapped[0:12]<br>ciphertext = wrapped[12:-16]<br>tag            = wrapped[-16:]</p><p>最后使用 KemKdf 派生的 KEK（派生方法详见KemKdf字段描述）和计算的 AAD （派生方法详见DekWrapAlgorithm字段描述中AAD计算方法）执行认证解密：<br>DEK = GCM-Decrypt(<br>    algorithm  = AES-256 或 SM4,<br>    key        = KEK,<br>    nonce      = nonce,<br>    ciphertext = ciphertext,<br>    tag        = tag,<br>    aad        = AAD<br>)<br>AES-GCM 和 SM4-GCM 均不使用填充。认证失败时必须终止处理，不得忽略 AAD 重试或使用未认证的输出。</p>
 * @method string getCiphertextBlob() 获取<p>数据密钥DataKey加密后的密文，用户需要自行保存该密文，KMS不托管用户的数据密钥。可以通过Decrypt接口从CiphertextBlob中获取数据密钥DataKey明文</p>
 * @method void setCiphertextBlob(string $CiphertextBlob) 设置<p>数据密钥DataKey加密后的密文，用户需要自行保存该密文，KMS不托管用户的数据密钥。可以通过Decrypt接口从CiphertextBlob中获取数据密钥DataKey明文</p>
 * @method string getDataKeyId() 获取<p>DataKey的全局唯一标识,当KMS托管数据密钥时返回。</p>
 * @method void setDataKeyId(string $DataKeyId) 设置<p>DataKey的全局唯一标识,当KMS托管数据密钥时返回。</p>
 * @method integer getTagCode() 获取<p>标签操作的返回码. 0: 成功；1: 内部错误；2: 业务处理错误</p>
 * @method void setTagCode(integer $TagCode) 设置<p>标签操作的返回码. 0: 成功；1: 内部错误；2: 业务处理错误</p>
 * @method string getTagMsg() 获取<p>标签操作的返回信息</p>
 * @method void setTagMsg(string $TagMsg) 设置<p>标签操作的返回信息</p>
 * @method string getKemCiphertext() 获取<p>ML-KEM 封装密文的 Base64 编码，用于接收方解封装共享密钥。</p>
 * @method void setKemCiphertext(string $KemCiphertext) 设置<p>ML-KEM 封装密文的 Base64 编码，用于接收方解封装共享密钥。</p>
 * @method string getKemAlgorithm() 获取<p>实际使用的 ML-KEM 算法（ML_KEM_768 或 ML_KEM_1024）。</p>
 * @method void setKemAlgorithm(string $KemAlgorithm) 设置<p>实际使用的 ML-KEM 算法（ML_KEM_768 或 ML_KEM_1024）。</p>
 * @method string getDekWrapAlgorithm() 获取<p>实际用于加密数据密钥的算法（AES_256_GCM 或 SM4_GCM）。</p>
 * @method void setDekWrapAlgorithm(string $DekWrapAlgorithm) 设置<p>实际用于加密数据密钥的算法（AES_256_GCM 或 SM4_GCM）。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GenerateDataKeyResponse extends AbstractModel
{
    /**
     * @var string <p>CMK的全局唯一标识</p>
     */
    public $KeyId;

    /**
     * @var string <p>若调用时未提供 EncryptionPublicKey，该字段值为生成的数据密钥 DataKey 的 Base64 编码的明文，需进行 Base64 解码以获取 DataKey 明文；若调用时提供了RSA或者SM2的 EncryptionPublicKey，则该字段值为使用 EncryptionPublicKey 公钥进行非对称加密后的 Base64 编码的密文。需在 Base64 解码后，使用用户上传的公钥对应的私钥进行进一步解密，以获取 DataKey 明文；如果EncryptionPublicKey 是 ML-KEM 算法公钥，客户端须先执行标准 Base64 解码，并按以下格式拆分：<br>wrapped   = Base64Decode(Plaintext)<br>wrapped   = nonce[12] || ciphertext || tag[16]<br>nonce       = wrapped[0:12]<br>ciphertext = wrapped[12:-16]<br>tag            = wrapped[-16:]</p><p>最后使用 KemKdf 派生的 KEK（派生方法详见KemKdf字段描述）和计算的 AAD （派生方法详见DekWrapAlgorithm字段描述中AAD计算方法）执行认证解密：<br>DEK = GCM-Decrypt(<br>    algorithm  = AES-256 或 SM4,<br>    key        = KEK,<br>    nonce      = nonce,<br>    ciphertext = ciphertext,<br>    tag        = tag,<br>    aad        = AAD<br>)<br>AES-GCM 和 SM4-GCM 均不使用填充。认证失败时必须终止处理，不得忽略 AAD 重试或使用未认证的输出。</p>
     */
    public $Plaintext;

    /**
     * @var string <p>数据密钥DataKey加密后的密文，用户需要自行保存该密文，KMS不托管用户的数据密钥。可以通过Decrypt接口从CiphertextBlob中获取数据密钥DataKey明文</p>
     */
    public $CiphertextBlob;

    /**
     * @var string <p>DataKey的全局唯一标识,当KMS托管数据密钥时返回。</p>
     */
    public $DataKeyId;

    /**
     * @var integer <p>标签操作的返回码. 0: 成功；1: 内部错误；2: 业务处理错误</p>
     */
    public $TagCode;

    /**
     * @var string <p>标签操作的返回信息</p>
     */
    public $TagMsg;

    /**
     * @var string <p>ML-KEM 封装密文的 Base64 编码，用于接收方解封装共享密钥。</p>
     */
    public $KemCiphertext;

    /**
     * @var string <p>实际使用的 ML-KEM 算法（ML_KEM_768 或 ML_KEM_1024）。</p>
     */
    public $KemAlgorithm;

    /**
     * @var string <p>实际用于加密数据密钥的算法（AES_256_GCM 或 SM4_GCM）。</p>
     */
    public $DekWrapAlgorithm;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $KeyId <p>CMK的全局唯一标识</p>
     * @param string $Plaintext <p>若调用时未提供 EncryptionPublicKey，该字段值为生成的数据密钥 DataKey 的 Base64 编码的明文，需进行 Base64 解码以获取 DataKey 明文；若调用时提供了RSA或者SM2的 EncryptionPublicKey，则该字段值为使用 EncryptionPublicKey 公钥进行非对称加密后的 Base64 编码的密文。需在 Base64 解码后，使用用户上传的公钥对应的私钥进行进一步解密，以获取 DataKey 明文；如果EncryptionPublicKey 是 ML-KEM 算法公钥，客户端须先执行标准 Base64 解码，并按以下格式拆分：<br>wrapped   = Base64Decode(Plaintext)<br>wrapped   = nonce[12] || ciphertext || tag[16]<br>nonce       = wrapped[0:12]<br>ciphertext = wrapped[12:-16]<br>tag            = wrapped[-16:]</p><p>最后使用 KemKdf 派生的 KEK（派生方法详见KemKdf字段描述）和计算的 AAD （派生方法详见DekWrapAlgorithm字段描述中AAD计算方法）执行认证解密：<br>DEK = GCM-Decrypt(<br>    algorithm  = AES-256 或 SM4,<br>    key        = KEK,<br>    nonce      = nonce,<br>    ciphertext = ciphertext,<br>    tag        = tag,<br>    aad        = AAD<br>)<br>AES-GCM 和 SM4-GCM 均不使用填充。认证失败时必须终止处理，不得忽略 AAD 重试或使用未认证的输出。</p>
     * @param string $CiphertextBlob <p>数据密钥DataKey加密后的密文，用户需要自行保存该密文，KMS不托管用户的数据密钥。可以通过Decrypt接口从CiphertextBlob中获取数据密钥DataKey明文</p>
     * @param string $DataKeyId <p>DataKey的全局唯一标识,当KMS托管数据密钥时返回。</p>
     * @param integer $TagCode <p>标签操作的返回码. 0: 成功；1: 内部错误；2: 业务处理错误</p>
     * @param string $TagMsg <p>标签操作的返回信息</p>
     * @param string $KemCiphertext <p>ML-KEM 封装密文的 Base64 编码，用于接收方解封装共享密钥。</p>
     * @param string $KemAlgorithm <p>实际使用的 ML-KEM 算法（ML_KEM_768 或 ML_KEM_1024）。</p>
     * @param string $DekWrapAlgorithm <p>实际用于加密数据密钥的算法（AES_256_GCM 或 SM4_GCM）。</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("Plaintext",$param) and $param["Plaintext"] !== null) {
            $this->Plaintext = $param["Plaintext"];
        }

        if (array_key_exists("CiphertextBlob",$param) and $param["CiphertextBlob"] !== null) {
            $this->CiphertextBlob = $param["CiphertextBlob"];
        }

        if (array_key_exists("DataKeyId",$param) and $param["DataKeyId"] !== null) {
            $this->DataKeyId = $param["DataKeyId"];
        }

        if (array_key_exists("TagCode",$param) and $param["TagCode"] !== null) {
            $this->TagCode = $param["TagCode"];
        }

        if (array_key_exists("TagMsg",$param) and $param["TagMsg"] !== null) {
            $this->TagMsg = $param["TagMsg"];
        }

        if (array_key_exists("KemCiphertext",$param) and $param["KemCiphertext"] !== null) {
            $this->KemCiphertext = $param["KemCiphertext"];
        }

        if (array_key_exists("KemAlgorithm",$param) and $param["KemAlgorithm"] !== null) {
            $this->KemAlgorithm = $param["KemAlgorithm"];
        }

        if (array_key_exists("DekWrapAlgorithm",$param) and $param["DekWrapAlgorithm"] !== null) {
            $this->DekWrapAlgorithm = $param["DekWrapAlgorithm"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
