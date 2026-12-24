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
 * GenerateDataKey请求参数结构体
 *
 * @method string getKeyId() 获取<p>CMK全局唯一标识符</p>
 * @method void setKeyId(string $KeyId) 设置<p>CMK全局唯一标识符</p>
 * @method string getKeySpec() 获取<p>指定生成Datakey的加密算法以及Datakey大小，AES_128或者AES_256。KeySpec 和 NumberOfBytes 必须指定一个</p>
 * @method void setKeySpec(string $KeySpec) 设置<p>指定生成Datakey的加密算法以及Datakey大小，AES_128或者AES_256。KeySpec 和 NumberOfBytes 必须指定一个</p>
 * @method integer getNumberOfBytes() 获取<p>生成的DataKey的长度，同时指定NumberOfBytes和KeySpec时，以NumberOfBytes为准。最小值为1， 最大值为1024。KeySpec 和 NumberOfBytes 必须指定一个</p>
 * @method void setNumberOfBytes(integer $NumberOfBytes) 设置<p>生成的DataKey的长度，同时指定NumberOfBytes和KeySpec时，以NumberOfBytes为准。最小值为1， 最大值为1024。KeySpec 和 NumberOfBytes 必须指定一个</p>
 * @method string getEncryptionContext() 获取<p>key/value对的json字符串，如果使用该字段，则返回的DataKey在解密时需要填入相同的字符串</p>
 * @method void setEncryptionContext(string $EncryptionContext) 设置<p>key/value对的json字符串，如果使用该字段，则返回的DataKey在解密时需要填入相同的字符串</p>
 * @method string getEncryptionPublicKey() 获取<p>PEM 格式公钥字符串，ML-KEM 的公钥为 RFC 4648 标准 Base64格式，支持 RSA2048，RSA3072，RSA4096，ML_KEM_768，ML_KEM_1024 和 SM2 公钥，用于对返回数据中的 Plaintext 值进行加密。若为空，则不对 Plaintext 值加密。</p>
 * @method void setEncryptionPublicKey(string $EncryptionPublicKey) 设置<p>PEM 格式公钥字符串，ML-KEM 的公钥为 RFC 4648 标准 Base64格式，支持 RSA2048，RSA3072，RSA4096，ML_KEM_768，ML_KEM_1024 和 SM2 公钥，用于对返回数据中的 Plaintext 值进行加密。若为空，则不对 Plaintext 值加密。</p>
 * @method string getEncryptionAlgorithm() 获取<p>非对称加密算法，配合 EncryptionPublicKey 对返回数据进行加密。目前支持：SM2（以 C1C3C2 格式返回密文），SM2_C1C3C2_ASN1 （以 C1C3C2 ASN1 格式返回密文），RSAES_PKCS1_V1_5，RSAES_OAEP_SHA_1，RSAES_OAEP_SHA_256，ML_KEM_768，ML_KEM_1024。若为空，则默认为 SM2。</p>
 * @method void setEncryptionAlgorithm(string $EncryptionAlgorithm) 设置<p>非对称加密算法，配合 EncryptionPublicKey 对返回数据进行加密。目前支持：SM2（以 C1C3C2 格式返回密文），SM2_C1C3C2_ASN1 （以 C1C3C2 ASN1 格式返回密文），RSAES_PKCS1_V1_5，RSAES_OAEP_SHA_1，RSAES_OAEP_SHA_256，ML_KEM_768，ML_KEM_1024。若为空，则默认为 SM2。</p>
 * @method integer getIsHostedByKms() 获取<p>表示生成的数据密钥是否被KMS托管。1:表示被KMS托管保存,0:表示KMS不托管。</p>
 * @method void setIsHostedByKms(integer $IsHostedByKms) 设置<p>表示生成的数据密钥是否被KMS托管。1:表示被KMS托管保存,0:表示KMS不托管。</p>
 * @method string getDataKeyName() 获取<p>数据密钥的名称，当IsHostedByKms为1时,必须填写。当IsHostedByKms为0时,可以不填，KMS不托管。</p>
 * @method void setDataKeyName(string $DataKeyName) 设置<p>数据密钥的名称，当IsHostedByKms为1时,必须填写。当IsHostedByKms为0时,可以不填，KMS不托管。</p>
 * @method string getDescription() 获取<p>数据密钥 的描述，最大100字节</p>
 * @method void setDescription(string $Description) 设置<p>数据密钥 的描述，最大100字节</p>
 * @method string getHsmClusterId() 获取<p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。</p>
 * @method void setHsmClusterId(string $HsmClusterId) 设置<p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。</p>
 * @method array getTags() 获取<p>标签列表,当参数IsHostedByKms=1，数据密钥托管到kms时有效.</p>
 * @method void setTags(array $Tags) 设置<p>标签列表,当参数IsHostedByKms=1，数据密钥托管到kms时有效.</p>
 * @method string getKemKdf() 获取<p>密钥派生算法，只对ML-KEM算法场景有效，可选；仅支持 HKDF-SHA256，未指定时默认使用该算法。</p>
 * @method void setKemKdf(string $KemKdf) 设置<p>密钥派生算法，只对ML-KEM算法场景有效，可选；仅支持 HKDF-SHA256，未指定时默认使用该算法。</p>
 * @method string getDekWrapAlgorithm() 获取<p>保护数据密钥的算法，只对ML-KEM算法场景有效，可选 AES_256_GCM 或 SM4_GCM；未指定时默认 AES_256_GCM。</p>
 * @method void setDekWrapAlgorithm(string $DekWrapAlgorithm) 设置<p>保护数据密钥的算法，只对ML-KEM算法场景有效，可选 AES_256_GCM 或 SM4_GCM；未指定时默认 AES_256_GCM。</p>
 */
class GenerateDataKeyRequest extends AbstractModel
{
    /**
     * @var string <p>CMK全局唯一标识符</p>
     */
    public $KeyId;

    /**
     * @var string <p>指定生成Datakey的加密算法以及Datakey大小，AES_128或者AES_256。KeySpec 和 NumberOfBytes 必须指定一个</p>
     */
    public $KeySpec;

    /**
     * @var integer <p>生成的DataKey的长度，同时指定NumberOfBytes和KeySpec时，以NumberOfBytes为准。最小值为1， 最大值为1024。KeySpec 和 NumberOfBytes 必须指定一个</p>
     */
    public $NumberOfBytes;

    /**
     * @var string <p>key/value对的json字符串，如果使用该字段，则返回的DataKey在解密时需要填入相同的字符串</p>
     */
    public $EncryptionContext;

    /**
     * @var string <p>PEM 格式公钥字符串，ML-KEM 的公钥为 RFC 4648 标准 Base64格式，支持 RSA2048，RSA3072，RSA4096，ML_KEM_768，ML_KEM_1024 和 SM2 公钥，用于对返回数据中的 Plaintext 值进行加密。若为空，则不对 Plaintext 值加密。</p>
     */
    public $EncryptionPublicKey;

    /**
     * @var string <p>非对称加密算法，配合 EncryptionPublicKey 对返回数据进行加密。目前支持：SM2（以 C1C3C2 格式返回密文），SM2_C1C3C2_ASN1 （以 C1C3C2 ASN1 格式返回密文），RSAES_PKCS1_V1_5，RSAES_OAEP_SHA_1，RSAES_OAEP_SHA_256，ML_KEM_768，ML_KEM_1024。若为空，则默认为 SM2。</p>
     */
    public $EncryptionAlgorithm;

    /**
     * @var integer <p>表示生成的数据密钥是否被KMS托管。1:表示被KMS托管保存,0:表示KMS不托管。</p>
     */
    public $IsHostedByKms;

    /**
     * @var string <p>数据密钥的名称，当IsHostedByKms为1时,必须填写。当IsHostedByKms为0时,可以不填，KMS不托管。</p>
     */
    public $DataKeyName;

    /**
     * @var string <p>数据密钥 的描述，最大100字节</p>
     */
    public $Description;

    /**
     * @var string <p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。</p>
     */
    public $HsmClusterId;

    /**
     * @var array <p>标签列表,当参数IsHostedByKms=1，数据密钥托管到kms时有效.</p>
     */
    public $Tags;

    /**
     * @var string <p>密钥派生算法，只对ML-KEM算法场景有效，可选；仅支持 HKDF-SHA256，未指定时默认使用该算法。</p>
     */
    public $KemKdf;

    /**
     * @var string <p>保护数据密钥的算法，只对ML-KEM算法场景有效，可选 AES_256_GCM 或 SM4_GCM；未指定时默认 AES_256_GCM。</p>
     */
    public $DekWrapAlgorithm;

    /**
     * @param string $KeyId <p>CMK全局唯一标识符</p>
     * @param string $KeySpec <p>指定生成Datakey的加密算法以及Datakey大小，AES_128或者AES_256。KeySpec 和 NumberOfBytes 必须指定一个</p>
     * @param integer $NumberOfBytes <p>生成的DataKey的长度，同时指定NumberOfBytes和KeySpec时，以NumberOfBytes为准。最小值为1， 最大值为1024。KeySpec 和 NumberOfBytes 必须指定一个</p>
     * @param string $EncryptionContext <p>key/value对的json字符串，如果使用该字段，则返回的DataKey在解密时需要填入相同的字符串</p>
     * @param string $EncryptionPublicKey <p>PEM 格式公钥字符串，ML-KEM 的公钥为 RFC 4648 标准 Base64格式，支持 RSA2048，RSA3072，RSA4096，ML_KEM_768，ML_KEM_1024 和 SM2 公钥，用于对返回数据中的 Plaintext 值进行加密。若为空，则不对 Plaintext 值加密。</p>
     * @param string $EncryptionAlgorithm <p>非对称加密算法，配合 EncryptionPublicKey 对返回数据进行加密。目前支持：SM2（以 C1C3C2 格式返回密文），SM2_C1C3C2_ASN1 （以 C1C3C2 ASN1 格式返回密文），RSAES_PKCS1_V1_5，RSAES_OAEP_SHA_1，RSAES_OAEP_SHA_256，ML_KEM_768，ML_KEM_1024。若为空，则默认为 SM2。</p>
     * @param integer $IsHostedByKms <p>表示生成的数据密钥是否被KMS托管。1:表示被KMS托管保存,0:表示KMS不托管。</p>
     * @param string $DataKeyName <p>数据密钥的名称，当IsHostedByKms为1时,必须填写。当IsHostedByKms为0时,可以不填，KMS不托管。</p>
     * @param string $Description <p>数据密钥 的描述，最大100字节</p>
     * @param string $HsmClusterId <p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。</p>
     * @param array $Tags <p>标签列表,当参数IsHostedByKms=1，数据密钥托管到kms时有效.</p>
     * @param string $KemKdf <p>密钥派生算法，只对ML-KEM算法场景有效，可选；仅支持 HKDF-SHA256，未指定时默认使用该算法。</p>
     * @param string $DekWrapAlgorithm <p>保护数据密钥的算法，只对ML-KEM算法场景有效，可选 AES_256_GCM 或 SM4_GCM；未指定时默认 AES_256_GCM。</p>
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

        if (array_key_exists("KeySpec",$param) and $param["KeySpec"] !== null) {
            $this->KeySpec = $param["KeySpec"];
        }

        if (array_key_exists("NumberOfBytes",$param) and $param["NumberOfBytes"] !== null) {
            $this->NumberOfBytes = $param["NumberOfBytes"];
        }

        if (array_key_exists("EncryptionContext",$param) and $param["EncryptionContext"] !== null) {
            $this->EncryptionContext = $param["EncryptionContext"];
        }

        if (array_key_exists("EncryptionPublicKey",$param) and $param["EncryptionPublicKey"] !== null) {
            $this->EncryptionPublicKey = $param["EncryptionPublicKey"];
        }

        if (array_key_exists("EncryptionAlgorithm",$param) and $param["EncryptionAlgorithm"] !== null) {
            $this->EncryptionAlgorithm = $param["EncryptionAlgorithm"];
        }

        if (array_key_exists("IsHostedByKms",$param) and $param["IsHostedByKms"] !== null) {
            $this->IsHostedByKms = $param["IsHostedByKms"];
        }

        if (array_key_exists("DataKeyName",$param) and $param["DataKeyName"] !== null) {
            $this->DataKeyName = $param["DataKeyName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("HsmClusterId",$param) and $param["HsmClusterId"] !== null) {
            $this->HsmClusterId = $param["HsmClusterId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("KemKdf",$param) and $param["KemKdf"] !== null) {
            $this->KemKdf = $param["KemKdf"];
        }

        if (array_key_exists("DekWrapAlgorithm",$param) and $param["DekWrapAlgorithm"] !== null) {
            $this->DekWrapAlgorithm = $param["DekWrapAlgorithm"];
        }
    }
}
