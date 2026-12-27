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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SSL加密配置
 *
 * @method string getEncryption() 获取<p>SSL加密状态，<br>enable-已开启<br>disable-未开启<br>enable_doing-开启中<br>disable_doing-关闭中<br>renew_doing-更新中<br>wait_doing-等待维护时间内执行</p>
 * @method void setEncryption(string $Encryption) 设置<p>SSL加密状态，<br>enable-已开启<br>disable-未开启<br>enable_doing-开启中<br>disable_doing-关闭中<br>renew_doing-更新中<br>wait_doing-等待维护时间内执行</p>
 * @method string getSSLValidityPeriod() 获取<p>SSL证书有效期，时间格式 YYYY-MM-DD HH:MM:SS</p>
 * @method void setSSLValidityPeriod(string $SSLValidityPeriod) 设置<p>SSL证书有效期，时间格式 YYYY-MM-DD HH:MM:SS</p>
 * @method integer getSSLValidity() 获取<p>SSL证书有效性，0-无效，1-有效</p>
 * @method void setSSLValidity(integer $SSLValidity) 设置<p>SSL证书有效性，0-无效，1-有效</p>
 * @method integer getIsKMS() 获取<p>是否是KMS的CMK证书</p>
 * @method void setIsKMS(integer $IsKMS) 设置<p>是否是KMS的CMK证书</p>
 * @method string getCMKId() 获取<p>KMS中购买的用户主密钥ID（CMK）</p>
 * @method void setCMKId(string $CMKId) 设置<p>KMS中购买的用户主密钥ID（CMK）</p>
 * @method string getCMKRegion() 获取<p>CMK所属的地域，不同地域的CMK数据不互通</p>
 * @method void setCMKRegion(string $CMKRegion) 设置<p>CMK所属的地域，不同地域的CMK数据不互通</p>
 * @method string getCertificateSource() 获取<p>SSL证书来源（云端/自定义）</p>
 * @method void setCertificateSource(string $CertificateSource) 设置<p>SSL证书来源（云端/自定义）</p>
 * @method string getCertificateName() 获取<p>自定义SSL证书ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCertificateName(string $CertificateName) 设置<p>自定义SSL证书ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSubjectAltName() 获取<p>自定义SSL证书中携带的SAN信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubjectAltName(array $SubjectAltName) 设置<p>自定义SSL证书中携带的SAN信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCertBeginTime() 获取<p>自定义SSL证书生效日期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCertBeginTime(string $CertBeginTime) 设置<p>自定义SSL证书生效日期</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SSLConfig extends AbstractModel
{
    /**
     * @var string <p>SSL加密状态，<br>enable-已开启<br>disable-未开启<br>enable_doing-开启中<br>disable_doing-关闭中<br>renew_doing-更新中<br>wait_doing-等待维护时间内执行</p>
     */
    public $Encryption;

    /**
     * @var string <p>SSL证书有效期，时间格式 YYYY-MM-DD HH:MM:SS</p>
     */
    public $SSLValidityPeriod;

    /**
     * @var integer <p>SSL证书有效性，0-无效，1-有效</p>
     */
    public $SSLValidity;

    /**
     * @var integer <p>是否是KMS的CMK证书</p>
     */
    public $IsKMS;

    /**
     * @var string <p>KMS中购买的用户主密钥ID（CMK）</p>
     */
    public $CMKId;

    /**
     * @var string <p>CMK所属的地域，不同地域的CMK数据不互通</p>
     */
    public $CMKRegion;

    /**
     * @var string <p>SSL证书来源（云端/自定义）</p>
     */
    public $CertificateSource;

    /**
     * @var string <p>自定义SSL证书ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CertificateName;

    /**
     * @var array <p>自定义SSL证书中携带的SAN信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubjectAltName;

    /**
     * @var string <p>自定义SSL证书生效日期</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CertBeginTime;

    /**
     * @param string $Encryption <p>SSL加密状态，<br>enable-已开启<br>disable-未开启<br>enable_doing-开启中<br>disable_doing-关闭中<br>renew_doing-更新中<br>wait_doing-等待维护时间内执行</p>
     * @param string $SSLValidityPeriod <p>SSL证书有效期，时间格式 YYYY-MM-DD HH:MM:SS</p>
     * @param integer $SSLValidity <p>SSL证书有效性，0-无效，1-有效</p>
     * @param integer $IsKMS <p>是否是KMS的CMK证书</p>
     * @param string $CMKId <p>KMS中购买的用户主密钥ID（CMK）</p>
     * @param string $CMKRegion <p>CMK所属的地域，不同地域的CMK数据不互通</p>
     * @param string $CertificateSource <p>SSL证书来源（云端/自定义）</p>
     * @param string $CertificateName <p>自定义SSL证书ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SubjectAltName <p>自定义SSL证书中携带的SAN信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CertBeginTime <p>自定义SSL证书生效日期</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Encryption",$param) and $param["Encryption"] !== null) {
            $this->Encryption = $param["Encryption"];
        }

        if (array_key_exists("SSLValidityPeriod",$param) and $param["SSLValidityPeriod"] !== null) {
            $this->SSLValidityPeriod = $param["SSLValidityPeriod"];
        }

        if (array_key_exists("SSLValidity",$param) and $param["SSLValidity"] !== null) {
            $this->SSLValidity = $param["SSLValidity"];
        }

        if (array_key_exists("IsKMS",$param) and $param["IsKMS"] !== null) {
            $this->IsKMS = $param["IsKMS"];
        }

        if (array_key_exists("CMKId",$param) and $param["CMKId"] !== null) {
            $this->CMKId = $param["CMKId"];
        }

        if (array_key_exists("CMKRegion",$param) and $param["CMKRegion"] !== null) {
            $this->CMKRegion = $param["CMKRegion"];
        }

        if (array_key_exists("CertificateSource",$param) and $param["CertificateSource"] !== null) {
            $this->CertificateSource = $param["CertificateSource"];
        }

        if (array_key_exists("CertificateName",$param) and $param["CertificateName"] !== null) {
            $this->CertificateName = $param["CertificateName"];
        }

        if (array_key_exists("SubjectAltName",$param) and $param["SubjectAltName"] !== null) {
            $this->SubjectAltName = $param["SubjectAltName"];
        }

        if (array_key_exists("CertBeginTime",$param) and $param["CertBeginTime"] !== null) {
            $this->CertBeginTime = $param["CertBeginTime"];
        }
    }
}
