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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 付费信息（OpenAPI）
 *
 * @method integer getAutoRenew() 获取自动续费。枚举值：0-手动续费（默认）、1-自动续费、2-明确不续费；后付费无需续费，固定 0
 * @method void setAutoRenew(integer $AutoRenew) 设置自动续费。枚举值：0-手动续费（默认）、1-自动续费、2-明确不续费；后付费无需续费，固定 0
 * @method integer getTimeSpan() 获取购买/续费时长，包年包月必填，最少 1，最长 120
 * @method void setTimeSpan(integer $TimeSpan) 设置购买/续费时长，包年包月必填，最少 1，最长 120
 * @method string getTimeUnit() 获取时长单位。枚举值：m（月，默认）、y（年）；实时集群包年包月仅接受 m 或 y
 * @method void setTimeUnit(string $TimeUnit) 设置时长单位。枚举值：m（月，默认）、y（年）；实时集群包年包月仅接受 m 或 y
 */
class PayInfoOpenAPI extends AbstractModel
{
    /**
     * @var integer 自动续费。枚举值：0-手动续费（默认）、1-自动续费、2-明确不续费；后付费无需续费，固定 0
     */
    public $AutoRenew;

    /**
     * @var integer 购买/续费时长，包年包月必填，最少 1，最长 120
     */
    public $TimeSpan;

    /**
     * @var string 时长单位。枚举值：m（月，默认）、y（年）；实时集群包年包月仅接受 m 或 y
     */
    public $TimeUnit;

    /**
     * @param integer $AutoRenew 自动续费。枚举值：0-手动续费（默认）、1-自动续费、2-明确不续费；后付费无需续费，固定 0
     * @param integer $TimeSpan 购买/续费时长，包年包月必填，最少 1，最长 120
     * @param string $TimeUnit 时长单位。枚举值：m（月，默认）、y（年）；实时集群包年包月仅接受 m 或 y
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
        if (array_key_exists("AutoRenew",$param) and $param["AutoRenew"] !== null) {
            $this->AutoRenew = $param["AutoRenew"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("TimeUnit",$param) and $param["TimeUnit"] !== null) {
            $this->TimeUnit = $param["TimeUnit"];
        }
    }
}
