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
namespace TencentCloud\Mqtt\V20240516\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CA证书信息
 *
 * @method string getCaCn() 获取<p>证书的公用名(Common Name)</p>
 * @method void setCaCn(string $CaCn) 设置<p>证书的公用名(Common Name)</p>
 * @method string getCaCertificate() 获取<p>证书内容</p>
 * @method void setCaCertificate(string $CaCertificate) 设置<p>证书内容</p>
 * @method string getCaSn() 获取<p>CA证书ID号</p>
 * @method void setCaSn(string $CaSn) 设置<p>CA证书ID号</p>
 * @method string getFormat() 获取<p>证书格式，当前仅支持 PEM 格式</p>
 * @method void setFormat(string $Format) 设置<p>证书格式，当前仅支持 PEM 格式</p>
 * @method string getVerificationCertificate() 获取<p>验证证书内容</p>
 * @method void setVerificationCertificate(string $VerificationCertificate) 设置<p>验证证书内容</p>
 * @method string getStatus() 获取<p>CA证书的状态<br>    ACTIVE：激活<br>    INACTIVE：未激活<br>    REVOKED：吊销<br>    PENDING_ACTIVATION：注册待激活</p>
 * @method void setStatus(string $Status) 设置<p>CA证书的状态<br>    ACTIVE：激活<br>    INACTIVE：未激活<br>    REVOKED：吊销<br>    PENDING_ACTIVATION：注册待激活</p>
 * @method integer getLastActivationTime() 获取<p>上次激活时间，毫秒级时间戳 。</p>
 * @method void setLastActivationTime(integer $LastActivationTime) 设置<p>上次激活时间，毫秒级时间戳 。</p>
 * @method integer getCreatedTime() 获取<p>创建时间，毫秒级时间戳 。</p>
 * @method void setCreatedTime(integer $CreatedTime) 设置<p>创建时间，毫秒级时间戳 。</p>
 * @method integer getUpdateTime() 获取<p>更新时间，毫秒级时间戳 。</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>更新时间，毫秒级时间戳 。</p>
 * @method integer getLastInactivationTime() 获取<p>上次去激活时间，毫秒级时间戳 。</p>
 * @method void setLastInactivationTime(integer $LastInactivationTime) 设置<p>上次去激活时间，毫秒级时间戳 。</p>
 * @method string getCaIssuerCn() 获取<p>Ca证书颁发者CN</p>
 * @method void setCaIssuerCn(string $CaIssuerCn) 设置<p>Ca证书颁发者CN</p>
 * @method integer getNotBeforeTime() 获取<p>生效时间，毫秒级时间戳 。</p>
 * @method void setNotBeforeTime(integer $NotBeforeTime) 设置<p>生效时间，毫秒级时间戳 。</p>
 * @method integer getNotAfterTime() 获取<p>失效时间，毫秒级时间戳 。</p>
 * @method void setNotAfterTime(integer $NotAfterTime) 设置<p>失效时间，毫秒级时间戳 。</p>
 */
class CaCertificateItem extends AbstractModel
{
    /**
     * @var string <p>证书的公用名(Common Name)</p>
     */
    public $CaCn;

    /**
     * @var string <p>证书内容</p>
     */
    public $CaCertificate;

    /**
     * @var string <p>CA证书ID号</p>
     */
    public $CaSn;

    /**
     * @var string <p>证书格式，当前仅支持 PEM 格式</p>
     */
    public $Format;

    /**
     * @var string <p>验证证书内容</p>
     */
    public $VerificationCertificate;

    /**
     * @var string <p>CA证书的状态<br>    ACTIVE：激活<br>    INACTIVE：未激活<br>    REVOKED：吊销<br>    PENDING_ACTIVATION：注册待激活</p>
     */
    public $Status;

    /**
     * @var integer <p>上次激活时间，毫秒级时间戳 。</p>
     */
    public $LastActivationTime;

    /**
     * @var integer <p>创建时间，毫秒级时间戳 。</p>
     */
    public $CreatedTime;

    /**
     * @var integer <p>更新时间，毫秒级时间戳 。</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>上次去激活时间，毫秒级时间戳 。</p>
     */
    public $LastInactivationTime;

    /**
     * @var string <p>Ca证书颁发者CN</p>
     */
    public $CaIssuerCn;

    /**
     * @var integer <p>生效时间，毫秒级时间戳 。</p>
     */
    public $NotBeforeTime;

    /**
     * @var integer <p>失效时间，毫秒级时间戳 。</p>
     */
    public $NotAfterTime;

    /**
     * @param string $CaCn <p>证书的公用名(Common Name)</p>
     * @param string $CaCertificate <p>证书内容</p>
     * @param string $CaSn <p>CA证书ID号</p>
     * @param string $Format <p>证书格式，当前仅支持 PEM 格式</p>
     * @param string $VerificationCertificate <p>验证证书内容</p>
     * @param string $Status <p>CA证书的状态<br>    ACTIVE：激活<br>    INACTIVE：未激活<br>    REVOKED：吊销<br>    PENDING_ACTIVATION：注册待激活</p>
     * @param integer $LastActivationTime <p>上次激活时间，毫秒级时间戳 。</p>
     * @param integer $CreatedTime <p>创建时间，毫秒级时间戳 。</p>
     * @param integer $UpdateTime <p>更新时间，毫秒级时间戳 。</p>
     * @param integer $LastInactivationTime <p>上次去激活时间，毫秒级时间戳 。</p>
     * @param string $CaIssuerCn <p>Ca证书颁发者CN</p>
     * @param integer $NotBeforeTime <p>生效时间，毫秒级时间戳 。</p>
     * @param integer $NotAfterTime <p>失效时间，毫秒级时间戳 。</p>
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
        if (array_key_exists("CaCn",$param) and $param["CaCn"] !== null) {
            $this->CaCn = $param["CaCn"];
        }

        if (array_key_exists("CaCertificate",$param) and $param["CaCertificate"] !== null) {
            $this->CaCertificate = $param["CaCertificate"];
        }

        if (array_key_exists("CaSn",$param) and $param["CaSn"] !== null) {
            $this->CaSn = $param["CaSn"];
        }

        if (array_key_exists("Format",$param) and $param["Format"] !== null) {
            $this->Format = $param["Format"];
        }

        if (array_key_exists("VerificationCertificate",$param) and $param["VerificationCertificate"] !== null) {
            $this->VerificationCertificate = $param["VerificationCertificate"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("LastActivationTime",$param) and $param["LastActivationTime"] !== null) {
            $this->LastActivationTime = $param["LastActivationTime"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("LastInactivationTime",$param) and $param["LastInactivationTime"] !== null) {
            $this->LastInactivationTime = $param["LastInactivationTime"];
        }

        if (array_key_exists("CaIssuerCn",$param) and $param["CaIssuerCn"] !== null) {
            $this->CaIssuerCn = $param["CaIssuerCn"];
        }

        if (array_key_exists("NotBeforeTime",$param) and $param["NotBeforeTime"] !== null) {
            $this->NotBeforeTime = $param["NotBeforeTime"];
        }

        if (array_key_exists("NotAfterTime",$param) and $param["NotAfterTime"] !== null) {
            $this->NotAfterTime = $param["NotAfterTime"];
        }
    }
}
