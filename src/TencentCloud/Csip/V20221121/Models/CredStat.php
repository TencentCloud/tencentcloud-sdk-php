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
 * 资产凭据统计（按凭据指纹去重的凭据组数）
 *
 * @method integer getLocalCount() 获取<p>未托管的凭据组数（按凭据指纹去重）</p>
 * @method void setLocalCount(integer $LocalCount) 设置<p>未托管的凭据组数（按凭据指纹去重）</p>
 * @method integer getEscrowCount() 获取<p>已托管的凭据组数（按凭据指纹去重）</p>
 * @method void setEscrowCount(integer $EscrowCount) 设置<p>已托管的凭据组数（按凭据指纹去重）</p>
 */
class CredStat extends AbstractModel
{
    /**
     * @var integer <p>未托管的凭据组数（按凭据指纹去重）</p>
     */
    public $LocalCount;

    /**
     * @var integer <p>已托管的凭据组数（按凭据指纹去重）</p>
     */
    public $EscrowCount;

    /**
     * @param integer $LocalCount <p>未托管的凭据组数（按凭据指纹去重）</p>
     * @param integer $EscrowCount <p>已托管的凭据组数（按凭据指纹去重）</p>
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
        if (array_key_exists("LocalCount",$param) and $param["LocalCount"] !== null) {
            $this->LocalCount = $param["LocalCount"];
        }

        if (array_key_exists("EscrowCount",$param) and $param["EscrowCount"] !== null) {
            $this->EscrowCount = $param["EscrowCount"];
        }
    }
}
