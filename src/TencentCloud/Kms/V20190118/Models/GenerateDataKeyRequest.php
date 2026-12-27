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
 * @method string getKemKdf() 获取<p>该字段只对ML-KEM算法场景有效，ML-KEM 共享秘密的密钥派生算法，仅在 EncryptionAlgorithm 为 ML_KEM_768 或 ML_KEM_1024 时有效。当前仅支持 HKDF-SHA256，未指定时默认使用该算法。</p><p>客户端先使用与 KemAlgorithm 匹配的 ML-KEM 私钥解封装响应中的 KemCiphertext，得到 32 字节共享秘密：<br>shared_secret = ML-KEM-Decapsulate(<br>    private_key,<br>    Base64Decode(KemCiphertext)<br>)</p><p>再按以下固定参数派生 KEK：<br>KEK = HKDF-SHA256(<br>    IKM    = shared_secret,<br>    salt   = 未提供,<br>    info   = ASCII(&quot;tencent-kms-dek-delivery-ml-kem&quot;),<br>    length = 32 或 16<br>)</p><p>DekWrapAlgorithm=AES_256_GCM 时，KEK 长度为 32 字节。<br>DekWrapAlgorithm=SM4_GCM 时，KEK 长度为 16 字节。<br>salt目前不需要提供，Python 中 salt=None，Go 中传 nil。<br>info区分大小写，固定为&quot;tencent-kms-dek-delivery-ml-kem&quot;。<br>共享秘密和 KEK 不得持久化、传输或记录到日志中。</p>
 * @method void setKemKdf(string $KemKdf) 设置<p>该字段只对ML-KEM算法场景有效，ML-KEM 共享秘密的密钥派生算法，仅在 EncryptionAlgorithm 为 ML_KEM_768 或 ML_KEM_1024 时有效。当前仅支持 HKDF-SHA256，未指定时默认使用该算法。</p><p>客户端先使用与 KemAlgorithm 匹配的 ML-KEM 私钥解封装响应中的 KemCiphertext，得到 32 字节共享秘密：<br>shared_secret = ML-KEM-Decapsulate(<br>    private_key,<br>    Base64Decode(KemCiphertext)<br>)</p><p>再按以下固定参数派生 KEK：<br>KEK = HKDF-SHA256(<br>    IKM    = shared_secret,<br>    salt   = 未提供,<br>    info   = ASCII(&quot;tencent-kms-dek-delivery-ml-kem&quot;),<br>    length = 32 或 16<br>)</p><p>DekWrapAlgorithm=AES_256_GCM 时，KEK 长度为 32 字节。<br>DekWrapAlgorithm=SM4_GCM 时，KEK 长度为 16 字节。<br>salt目前不需要提供，Python 中 salt=None，Go 中传 nil。<br>info区分大小写，固定为&quot;tencent-kms-dek-delivery-ml-kem&quot;。<br>共享秘密和 KEK 不得持久化、传输或记录到日志中。</p>
 * @method string getDekWrapAlgorithm() 获取<p>该字段只对ML-KEM算法场景有效，ML-KEM 场景下保护返回数据密钥 DEK 的算法，可选 AES_256_GCM 或 SM4_GCM；未指定时默认使用 AES_256_GCM。</p><p>客户端执行 GCM 认证解密前，必须按以下字节协议计算 AAD。|| 表示字节拼接，u32be(n) 表示 4 字节无符号大端整数：</p><p>AAD = u32be(len(F1)) || F1<br>   || u32be(len(F2)) || F2<br>   || u32be(len(F3)) || F3<br>   || u32be(len(F4)) || F4</p><p>F1 = UTF8(请求中的 KeyId)<br>F2 = ASCII(响应中的 KemAlgorithm)<br>F3 = ASCII(响应中的 DekWrapAlgorithm)<br>F4 = UTF8(请求中 EncryptionContext 解码后的原始字符串值)<br>len(Fn) 是字段编码后的字节长度，不是字符数量。未传 EncryptionContext 时，F4 为零长度字节串，但仍须写入 u32be(0)。EncryptionContext 不得重新格式化或重新序列化，否则会导致 AAD 不一致和 GCM 认证失败。</p>
 * @method void setDekWrapAlgorithm(string $DekWrapAlgorithm) 设置<p>该字段只对ML-KEM算法场景有效，ML-KEM 场景下保护返回数据密钥 DEK 的算法，可选 AES_256_GCM 或 SM4_GCM；未指定时默认使用 AES_256_GCM。</p><p>客户端执行 GCM 认证解密前，必须按以下字节协议计算 AAD。|| 表示字节拼接，u32be(n) 表示 4 字节无符号大端整数：</p><p>AAD = u32be(len(F1)) || F1<br>   || u32be(len(F2)) || F2<br>   || u32be(len(F3)) || F3<br>   || u32be(len(F4)) || F4</p><p>F1 = UTF8(请求中的 KeyId)<br>F2 = ASCII(响应中的 KemAlgorithm)<br>F3 = ASCII(响应中的 DekWrapAlgorithm)<br>F4 = UTF8(请求中 EncryptionContext 解码后的原始字符串值)<br>len(Fn) 是字段编码后的字节长度，不是字符数量。未传 EncryptionContext 时，F4 为零长度字节串，但仍须写入 u32be(0)。EncryptionContext 不得重新格式化或重新序列化，否则会导致 AAD 不一致和 GCM 认证失败。</p>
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
     * @var string <p>该字段只对ML-KEM算法场景有效，ML-KEM 共享秘密的密钥派生算法，仅在 EncryptionAlgorithm 为 ML_KEM_768 或 ML_KEM_1024 时有效。当前仅支持 HKDF-SHA256，未指定时默认使用该算法。</p><p>客户端先使用与 KemAlgorithm 匹配的 ML-KEM 私钥解封装响应中的 KemCiphertext，得到 32 字节共享秘密：<br>shared_secret = ML-KEM-Decapsulate(<br>    private_key,<br>    Base64Decode(KemCiphertext)<br>)</p><p>再按以下固定参数派生 KEK：<br>KEK = HKDF-SHA256(<br>    IKM    = shared_secret,<br>    salt   = 未提供,<br>    info   = ASCII(&quot;tencent-kms-dek-delivery-ml-kem&quot;),<br>    length = 32 或 16<br>)</p><p>DekWrapAlgorithm=AES_256_GCM 时，KEK 长度为 32 字节。<br>DekWrapAlgorithm=SM4_GCM 时，KEK 长度为 16 字节。<br>salt目前不需要提供，Python 中 salt=None，Go 中传 nil。<br>info区分大小写，固定为&quot;tencent-kms-dek-delivery-ml-kem&quot;。<br>共享秘密和 KEK 不得持久化、传输或记录到日志中。</p>
     */
    public $KemKdf;

    /**
     * @var string <p>该字段只对ML-KEM算法场景有效，ML-KEM 场景下保护返回数据密钥 DEK 的算法，可选 AES_256_GCM 或 SM4_GCM；未指定时默认使用 AES_256_GCM。</p><p>客户端执行 GCM 认证解密前，必须按以下字节协议计算 AAD。|| 表示字节拼接，u32be(n) 表示 4 字节无符号大端整数：</p><p>AAD = u32be(len(F1)) || F1<br>   || u32be(len(F2)) || F2<br>   || u32be(len(F3)) || F3<br>   || u32be(len(F4)) || F4</p><p>F1 = UTF8(请求中的 KeyId)<br>F2 = ASCII(响应中的 KemAlgorithm)<br>F3 = ASCII(响应中的 DekWrapAlgorithm)<br>F4 = UTF8(请求中 EncryptionContext 解码后的原始字符串值)<br>len(Fn) 是字段编码后的字节长度，不是字符数量。未传 EncryptionContext 时，F4 为零长度字节串，但仍须写入 u32be(0)。EncryptionContext 不得重新格式化或重新序列化，否则会导致 AAD 不一致和 GCM 认证失败。</p>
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
     * @param string $KemKdf <p>该字段只对ML-KEM算法场景有效，ML-KEM 共享秘密的密钥派生算法，仅在 EncryptionAlgorithm 为 ML_KEM_768 或 ML_KEM_1024 时有效。当前仅支持 HKDF-SHA256，未指定时默认使用该算法。</p><p>客户端先使用与 KemAlgorithm 匹配的 ML-KEM 私钥解封装响应中的 KemCiphertext，得到 32 字节共享秘密：<br>shared_secret = ML-KEM-Decapsulate(<br>    private_key,<br>    Base64Decode(KemCiphertext)<br>)</p><p>再按以下固定参数派生 KEK：<br>KEK = HKDF-SHA256(<br>    IKM    = shared_secret,<br>    salt   = 未提供,<br>    info   = ASCII(&quot;tencent-kms-dek-delivery-ml-kem&quot;),<br>    length = 32 或 16<br>)</p><p>DekWrapAlgorithm=AES_256_GCM 时，KEK 长度为 32 字节。<br>DekWrapAlgorithm=SM4_GCM 时，KEK 长度为 16 字节。<br>salt目前不需要提供，Python 中 salt=None，Go 中传 nil。<br>info区分大小写，固定为&quot;tencent-kms-dek-delivery-ml-kem&quot;。<br>共享秘密和 KEK 不得持久化、传输或记录到日志中。</p>
     * @param string $DekWrapAlgorithm <p>该字段只对ML-KEM算法场景有效，ML-KEM 场景下保护返回数据密钥 DEK 的算法，可选 AES_256_GCM 或 SM4_GCM；未指定时默认使用 AES_256_GCM。</p><p>客户端执行 GCM 认证解密前，必须按以下字节协议计算 AAD。|| 表示字节拼接，u32be(n) 表示 4 字节无符号大端整数：</p><p>AAD = u32be(len(F1)) || F1<br>   || u32be(len(F2)) || F2<br>   || u32be(len(F3)) || F3<br>   || u32be(len(F4)) || F4</p><p>F1 = UTF8(请求中的 KeyId)<br>F2 = ASCII(响应中的 KemAlgorithm)<br>F3 = ASCII(响应中的 DekWrapAlgorithm)<br>F4 = UTF8(请求中 EncryptionContext 解码后的原始字符串值)<br>len(Fn) 是字段编码后的字节长度，不是字符数量。未传 EncryptionContext 时，F4 为零长度字节串，但仍须写入 u32be(0)。EncryptionContext 不得重新格式化或重新序列化，否则会导致 AAD 不一致和 GCM 认证失败。</p>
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
