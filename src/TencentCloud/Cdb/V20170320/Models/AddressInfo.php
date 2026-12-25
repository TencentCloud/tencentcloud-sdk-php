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
namespace TencentCloud\Cdb\V20170320\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 实例地址信息
 *
 * @method string getResourceId() 获取<p>地址的资源id标识。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>地址的资源id标识。</p>
 * @method string getUniqVpcId() 获取<p>地址所在的vpc。</p>
 * @method void setUniqVpcId(string $UniqVpcId) 设置<p>地址所在的vpc。</p>
 * @method string getUniqSubnetId() 获取<p>地址所在的子网。</p>
 * @method void setUniqSubnetId(string $UniqSubnetId) 设置<p>地址所在的子网。</p>
 * @method string getVip() 获取<p>地址的vip。</p>
 * @method void setVip(string $Vip) 设置<p>地址的vip。</p>
 * @method integer getVPort() 获取<p>地址的端口。</p>
 * @method void setVPort(integer $VPort) 设置<p>地址的端口。</p>
 * @method string getWanDomain() 获取<p>外网地址域名。</p>
 * @method void setWanDomain(string $WanDomain) 设置<p>外网地址域名。</p>
 * @method integer getWanPort() 获取<p>外网地址端口。</p>
 * @method void setWanPort(integer $WanPort) 设置<p>外网地址端口。</p>
 */
class AddressInfo extends AbstractModel
{
    /**
     * @var string <p>地址的资源id标识。</p>
     */
    public $ResourceId;

    /**
     * @var string <p>地址所在的vpc。</p>
     */
    public $UniqVpcId;

    /**
     * @var string <p>地址所在的子网。</p>
     */
    public $UniqSubnetId;

    /**
     * @var string <p>地址的vip。</p>
     */
    public $Vip;

    /**
     * @var integer <p>地址的端口。</p>
     */
    public $VPort;

    /**
     * @var string <p>外网地址域名。</p>
     */
    public $WanDomain;

    /**
     * @var integer <p>外网地址端口。</p>
     */
    public $WanPort;

    /**
     * @param string $ResourceId <p>地址的资源id标识。</p>
     * @param string $UniqVpcId <p>地址所在的vpc。</p>
     * @param string $UniqSubnetId <p>地址所在的子网。</p>
     * @param string $Vip <p>地址的vip。</p>
     * @param integer $VPort <p>地址的端口。</p>
     * @param string $WanDomain <p>外网地址域名。</p>
     * @param integer $WanPort <p>外网地址端口。</p>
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("UniqVpcId",$param) and $param["UniqVpcId"] !== null) {
            $this->UniqVpcId = $param["UniqVpcId"];
        }

        if (array_key_exists("UniqSubnetId",$param) and $param["UniqSubnetId"] !== null) {
            $this->UniqSubnetId = $param["UniqSubnetId"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("VPort",$param) and $param["VPort"] !== null) {
            $this->VPort = $param["VPort"];
        }

        if (array_key_exists("WanDomain",$param) and $param["WanDomain"] !== null) {
            $this->WanDomain = $param["WanDomain"];
        }

        if (array_key_exists("WanPort",$param) and $param["WanPort"] !== null) {
            $this->WanPort = $param["WanPort"];
        }
    }
}
