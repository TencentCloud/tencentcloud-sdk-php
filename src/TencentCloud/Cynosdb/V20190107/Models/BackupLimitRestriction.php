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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 备份下载限制参数
 *
 * @method string getLimitType() 获取<p>限制类型</p>
 * @method void setLimitType(string $LimitType) 设置<p>限制类型</p>
 * @method string getVpcComparisonSymbol() 获取<p>该参数仅支持 In， 表示 LimitVpc 指定的vpc可以下载。默认为In</p>
 * @method void setVpcComparisonSymbol(string $VpcComparisonSymbol) 设置<p>该参数仅支持 In， 表示 LimitVpc 指定的vpc可以下载。默认为In</p>
 * @method string getIpComparisonSymbol() 获取<p>In: 指定的ip可以下载； NotIn: 指定的ip不可以下载</p>
 * @method void setIpComparisonSymbol(string $IpComparisonSymbol) 设置<p>In: 指定的ip可以下载； NotIn: 指定的ip不可以下载</p>
 * @method array getLimitVpcs() 获取<p>限制下载的vpc设置</p>
 * @method void setLimitVpcs(array $LimitVpcs) 设置<p>限制下载的vpc设置</p>
 * @method array getLimitIps() 获取<p>限制下载的ip设置</p>
 * @method void setLimitIps(array $LimitIps) 设置<p>限制下载的ip设置</p>
 */
class BackupLimitRestriction extends AbstractModel
{
    /**
     * @var string <p>限制类型</p>
     */
    public $LimitType;

    /**
     * @var string <p>该参数仅支持 In， 表示 LimitVpc 指定的vpc可以下载。默认为In</p>
     */
    public $VpcComparisonSymbol;

    /**
     * @var string <p>In: 指定的ip可以下载； NotIn: 指定的ip不可以下载</p>
     */
    public $IpComparisonSymbol;

    /**
     * @var array <p>限制下载的vpc设置</p>
     */
    public $LimitVpcs;

    /**
     * @var array <p>限制下载的ip设置</p>
     */
    public $LimitIps;

    /**
     * @param string $LimitType <p>限制类型</p>
     * @param string $VpcComparisonSymbol <p>该参数仅支持 In， 表示 LimitVpc 指定的vpc可以下载。默认为In</p>
     * @param string $IpComparisonSymbol <p>In: 指定的ip可以下载； NotIn: 指定的ip不可以下载</p>
     * @param array $LimitVpcs <p>限制下载的vpc设置</p>
     * @param array $LimitIps <p>限制下载的ip设置</p>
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
        if (array_key_exists("LimitType",$param) and $param["LimitType"] !== null) {
            $this->LimitType = $param["LimitType"];
        }

        if (array_key_exists("VpcComparisonSymbol",$param) and $param["VpcComparisonSymbol"] !== null) {
            $this->VpcComparisonSymbol = $param["VpcComparisonSymbol"];
        }

        if (array_key_exists("IpComparisonSymbol",$param) and $param["IpComparisonSymbol"] !== null) {
            $this->IpComparisonSymbol = $param["IpComparisonSymbol"];
        }

        if (array_key_exists("LimitVpcs",$param) and $param["LimitVpcs"] !== null) {
            $this->LimitVpcs = [];
            foreach ($param["LimitVpcs"] as $key => $value){
                $obj = new BackupLimitVpcItem();
                $obj->deserialize($value);
                array_push($this->LimitVpcs, $obj);
            }
        }

        if (array_key_exists("LimitIps",$param) and $param["LimitIps"] !== null) {
            $this->LimitIps = $param["LimitIps"];
        }
    }
}
