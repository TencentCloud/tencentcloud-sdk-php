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
namespace TencentCloud\Tdmysql\V20211122\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyInstanceNetwork请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getVpcId() 获取<p>希望转到的VPC网络的VpcId</p>
 * @method void setVpcId(string $VpcId) 设置<p>希望转到的VPC网络的VpcId</p>
 * @method string getSubnetId() 获取<p>希望转到的VPC网络的子网ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>希望转到的VPC网络的子网ID</p>
 * @method integer getVipReleaseDelay() 获取<p>VIP保留时长，单位小时，取值范围（0~168），0表示立即释放，有一分钟释放延迟。不传此参数，默认24小时释放VIP。</p>
 * @method void setVipReleaseDelay(integer $VipReleaseDelay) 设置<p>VIP保留时长，单位小时，取值范围（0~168），0表示立即释放，有一分钟释放延迟。不传此参数，默认24小时释放VIP。</p>
 * @method string getVip() 获取<p>指定vip变更，不填表示随机vip</p>
 * @method void setVip(string $Vip) 设置<p>指定vip变更，不填表示随机vip</p>
 */
class ModifyInstanceNetworkRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>希望转到的VPC网络的VpcId</p>
     */
    public $VpcId;

    /**
     * @var string <p>希望转到的VPC网络的子网ID</p>
     */
    public $SubnetId;

    /**
     * @var integer <p>VIP保留时长，单位小时，取值范围（0~168），0表示立即释放，有一分钟释放延迟。不传此参数，默认24小时释放VIP。</p>
     */
    public $VipReleaseDelay;

    /**
     * @var string <p>指定vip变更，不填表示随机vip</p>
     */
    public $Vip;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $VpcId <p>希望转到的VPC网络的VpcId</p>
     * @param string $SubnetId <p>希望转到的VPC网络的子网ID</p>
     * @param integer $VipReleaseDelay <p>VIP保留时长，单位小时，取值范围（0~168），0表示立即释放，有一分钟释放延迟。不传此参数，默认24小时释放VIP。</p>
     * @param string $Vip <p>指定vip变更，不填表示随机vip</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VipReleaseDelay",$param) and $param["VipReleaseDelay"] !== null) {
            $this->VipReleaseDelay = $param["VipReleaseDelay"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }
    }
}
