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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 多云主机资产统计
 *
 * @method string getCloudFromEnum() 获取<p>云服务商枚举</p>
 * @method void setCloudFromEnum(string $CloudFromEnum) 设置<p>云服务商枚举</p>
 * @method integer getCount() 获取<p>主机数量</p>
 * @method void setCount(integer $Count) 设置<p>主机数量</p>
 */
class CloudMachineInfo extends AbstractModel
{
    /**
     * @var string <p>云服务商枚举</p>
     */
    public $CloudFromEnum;

    /**
     * @var integer <p>主机数量</p>
     */
    public $Count;

    /**
     * @param string $CloudFromEnum <p>云服务商枚举</p>
     * @param integer $Count <p>主机数量</p>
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
        if (array_key_exists("CloudFromEnum",$param) and $param["CloudFromEnum"] !== null) {
            $this->CloudFromEnum = $param["CloudFromEnum"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }
    }
}
