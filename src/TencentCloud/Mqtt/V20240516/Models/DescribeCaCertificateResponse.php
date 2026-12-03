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
 * DescribeCaCertificate返回参数结构体
 *
 * @method integer getCreatedTime() 获取<p>创建时间，毫秒级时间戳 。</p>
 * @method void setCreatedTime(integer $CreatedTime) 设置<p>创建时间，毫秒级时间戳 。</p>
 * @method integer getUpdateTime() 获取<p>上次更新时间，毫秒级时间戳 。</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>上次更新时间，毫秒级时间戳 。</p>
 * @method integer getNotAfterTime() 获取<p>失效日期，毫秒级时间戳 。</p>
 * @method void setNotAfterTime(integer $NotAfterTime) 设置<p>失效日期，毫秒级时间戳 。</p>
 * @method integer getLastActivationTime() 获取<p>上次激活时间，毫秒级时间戳 。</p>
 * @method void setLastActivationTime(integer $LastActivationTime) 设置<p>上次激活时间，毫秒级时间戳 。</p>
 * @method integer getLastInactivationTime() 获取<p>上次吊销时间，毫秒级时间戳 。</p>
 * @method void setLastInactivationTime(integer $LastInactivationTime) 设置<p>上次吊销时间，毫秒级时间戳 。</p>
 * @method string getStatus() 获取<p>CA证书状态<br> ACTIVE：激活<br>INACTIVE：未激活</p>
 * @method void setStatus(string $Status) 设置<p>CA证书状态<br> ACTIVE：激活<br>INACTIVE：未激活</p>
 * @method string getCaSn() 获取<p>CA证书ID号</p>
 * @method void setCaSn(string $CaSn) 设置<p>CA证书ID号</p>
 * @method string getCaCn() 获取<p>证书的CN（Common Name），证书中用于标识主体的名称，通常是域名或组织名称</p>
 * @method void setCaCn(string $CaCn) 设置<p>证书的CN（Common Name），证书中用于标识主体的名称，通常是域名或组织名称</p>
 * @method string getCaCertificate() 获取<p>证书内容</p>
 * @method void setCaCertificate(string $CaCertificate) 设置<p>证书内容</p>
 * @method string getFormat() 获取<p>证书格式，当仅支持PEM格式</p>
 * @method void setFormat(string $Format) 设置<p>证书格式，当仅支持PEM格式</p>
 * @method string getCaIssuerCn() 获取<p>Ca证书颁发者CN</p>
 * @method void setCaIssuerCn(string $CaIssuerCn) 设置<p>Ca证书颁发者CN</p>
 * @method integer getNotBeforeTime() 获取<p>生效开始时间，毫秒级时间戳 。</p>
 * @method void setNotBeforeTime(integer $NotBeforeTime) 设置<p>生效开始时间，毫秒级时间戳 。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCaCertificateResponse extends AbstractModel
{
    /**
     * @var integer <p>创建时间，毫秒级时间戳 。</p>
     */
    public $CreatedTime;

    /**
     * @var integer <p>上次更新时间，毫秒级时间戳 。</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>失效日期，毫秒级时间戳 。</p>
     */
    public $NotAfterTime;

    /**
     * @var integer <p>上次激活时间，毫秒级时间戳 。</p>
     */
    public $LastActivationTime;

    /**
     * @var integer <p>上次吊销时间，毫秒级时间戳 。</p>
     */
    public $LastInactivationTime;

    /**
     * @var string <p>CA证书状态<br> ACTIVE：激活<br>INACTIVE：未激活</p>
     */
    public $Status;

    /**
     * @var string <p>CA证书ID号</p>
     */
    public $CaSn;

    /**
     * @var string <p>证书的CN（Common Name），证书中用于标识主体的名称，通常是域名或组织名称</p>
     */
    public $CaCn;

    /**
     * @var string <p>证书内容</p>
     */
    public $CaCertificate;

    /**
     * @var string <p>证书格式，当仅支持PEM格式</p>
     */
    public $Format;

    /**
     * @var string <p>Ca证书颁发者CN</p>
     */
    public $CaIssuerCn;

    /**
     * @var integer <p>生效开始时间，毫秒级时间戳 。</p>
     */
    public $NotBeforeTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $CreatedTime <p>创建时间，毫秒级时间戳 。</p>
     * @param integer $UpdateTime <p>上次更新时间，毫秒级时间戳 。</p>
     * @param integer $NotAfterTime <p>失效日期，毫秒级时间戳 。</p>
     * @param integer $LastActivationTime <p>上次激活时间，毫秒级时间戳 。</p>
     * @param integer $LastInactivationTime <p>上次吊销时间，毫秒级时间戳 。</p>
     * @param string $Status <p>CA证书状态<br> ACTIVE：激活<br>INACTIVE：未激活</p>
     * @param string $CaSn <p>CA证书ID号</p>
     * @param string $CaCn <p>证书的CN（Common Name），证书中用于标识主体的名称，通常是域名或组织名称</p>
     * @param string $CaCertificate <p>证书内容</p>
     * @param string $Format <p>证书格式，当仅支持PEM格式</p>
     * @param string $CaIssuerCn <p>Ca证书颁发者CN</p>
     * @param integer $NotBeforeTime <p>生效开始时间，毫秒级时间戳 。</p>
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
        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("NotAfterTime",$param) and $param["NotAfterTime"] !== null) {
            $this->NotAfterTime = $param["NotAfterTime"];
        }

        if (array_key_exists("LastActivationTime",$param) and $param["LastActivationTime"] !== null) {
            $this->LastActivationTime = $param["LastActivationTime"];
        }

        if (array_key_exists("LastInactivationTime",$param) and $param["LastInactivationTime"] !== null) {
            $this->LastInactivationTime = $param["LastInactivationTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CaSn",$param) and $param["CaSn"] !== null) {
            $this->CaSn = $param["CaSn"];
        }

        if (array_key_exists("CaCn",$param) and $param["CaCn"] !== null) {
            $this->CaCn = $param["CaCn"];
        }

        if (array_key_exists("CaCertificate",$param) and $param["CaCertificate"] !== null) {
            $this->CaCertificate = $param["CaCertificate"];
        }

        if (array_key_exists("Format",$param) and $param["Format"] !== null) {
            $this->Format = $param["Format"];
        }

        if (array_key_exists("CaIssuerCn",$param) and $param["CaIssuerCn"] !== null) {
            $this->CaIssuerCn = $param["CaIssuerCn"];
        }

        if (array_key_exists("NotBeforeTime",$param) and $param["NotBeforeTime"] !== null) {
            $this->NotBeforeTime = $param["NotBeforeTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
