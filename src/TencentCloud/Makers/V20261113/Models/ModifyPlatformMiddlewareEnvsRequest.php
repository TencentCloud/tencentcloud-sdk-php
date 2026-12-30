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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPlatformMiddlewareEnvs请求参数结构体
 *
 * @method string getZoneId() 获取站点 ID，须显式指定，至少包含一个非空白字符。
 * @method void setZoneId(string $ZoneId) 设置站点 ID，须显式指定，至少包含一个非空白字符。
 * @method array getEnvs() 获取完整目标环境变量列表，最多 64 项；传空数组清空全部变量。
 * @method void setEnvs(array $Envs) 设置完整目标环境变量列表，最多 64 项；传空数组清空全部变量。
 */
class ModifyPlatformMiddlewareEnvsRequest extends AbstractModel
{
    /**
     * @var string 站点 ID，须显式指定，至少包含一个非空白字符。
     */
    public $ZoneId;

    /**
     * @var array 完整目标环境变量列表，最多 64 项；传空数组清空全部变量。
     */
    public $Envs;

    /**
     * @param string $ZoneId 站点 ID，须显式指定，至少包含一个非空白字符。
     * @param array $Envs 完整目标环境变量列表，最多 64 项；传空数组清空全部变量。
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Envs",$param) and $param["Envs"] !== null) {
            $this->Envs = [];
            foreach ($param["Envs"] as $key => $value){
                $obj = new PlatformMiddlewareEnvItem();
                $obj->deserialize($value);
                array_push($this->Envs, $obj);
            }
        }
    }
}
