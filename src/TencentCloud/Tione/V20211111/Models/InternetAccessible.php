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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 网络带宽相关信息配置
 *
 * @method string getInternetChargeType() 获取<p>计费类型</p>
 * @method void setInternetChargeType(string $InternetChargeType) 设置<p>计费类型</p>
 * @method integer getInternetMaxBandwidthOut() 获取<p>带宽</p>
 * @method void setInternetMaxBandwidthOut(integer $InternetMaxBandwidthOut) 设置<p>带宽</p>
 * @method boolean getPublicIpAssigned() 获取<p>是否已指定公网ip</p>
 * @method void setPublicIpAssigned(boolean $PublicIpAssigned) 设置<p>是否已指定公网ip</p>
 * @method string getBandwidthPackageId() 获取<p>带宽包</p>
 * @method void setBandwidthPackageId(string $BandwidthPackageId) 设置<p>带宽包</p>
 * @method string getInternetServiceProvider() 获取<p>网络提供方</p>
 * @method void setInternetServiceProvider(string $InternetServiceProvider) 设置<p>网络提供方</p>
 */
class InternetAccessible extends AbstractModel
{
    /**
     * @var string <p>计费类型</p>
     */
    public $InternetChargeType;

    /**
     * @var integer <p>带宽</p>
     */
    public $InternetMaxBandwidthOut;

    /**
     * @var boolean <p>是否已指定公网ip</p>
     */
    public $PublicIpAssigned;

    /**
     * @var string <p>带宽包</p>
     */
    public $BandwidthPackageId;

    /**
     * @var string <p>网络提供方</p>
     */
    public $InternetServiceProvider;

    /**
     * @param string $InternetChargeType <p>计费类型</p>
     * @param integer $InternetMaxBandwidthOut <p>带宽</p>
     * @param boolean $PublicIpAssigned <p>是否已指定公网ip</p>
     * @param string $BandwidthPackageId <p>带宽包</p>
     * @param string $InternetServiceProvider <p>网络提供方</p>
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
        if (array_key_exists("InternetChargeType",$param) and $param["InternetChargeType"] !== null) {
            $this->InternetChargeType = $param["InternetChargeType"];
        }

        if (array_key_exists("InternetMaxBandwidthOut",$param) and $param["InternetMaxBandwidthOut"] !== null) {
            $this->InternetMaxBandwidthOut = $param["InternetMaxBandwidthOut"];
        }

        if (array_key_exists("PublicIpAssigned",$param) and $param["PublicIpAssigned"] !== null) {
            $this->PublicIpAssigned = $param["PublicIpAssigned"];
        }

        if (array_key_exists("BandwidthPackageId",$param) and $param["BandwidthPackageId"] !== null) {
            $this->BandwidthPackageId = $param["BandwidthPackageId"];
        }

        if (array_key_exists("InternetServiceProvider",$param) and $param["InternetServiceProvider"] !== null) {
            $this->InternetServiceProvider = $param["InternetServiceProvider"];
        }
    }
}
