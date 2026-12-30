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
 * ModifyPlatformMiddlewareKvBinds请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID，须显式指定，至少包含一个非空白字符。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID，须显式指定，至少包含一个非空白字符。</p>
 * @method array getBinds() 获取<p>完整目标绑定列表；传空数组清空全部绑定。</p>
 * @method void setBinds(array $Binds) 设置<p>完整目标绑定列表；传空数组清空全部绑定。</p>
 */
class ModifyPlatformMiddlewareKvBindsRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID，须显式指定，至少包含一个非空白字符。</p>
     */
    public $ZoneId;

    /**
     * @var array <p>完整目标绑定列表；传空数组清空全部绑定。</p>
     */
    public $Binds;

    /**
     * @param string $ZoneId <p>站点 ID，须显式指定，至少包含一个非空白字符。</p>
     * @param array $Binds <p>完整目标绑定列表；传空数组清空全部绑定。</p>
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

        if (array_key_exists("Binds",$param) and $param["Binds"] !== null) {
            $this->Binds = [];
            foreach ($param["Binds"] as $key => $value){
                $obj = new PlatformMiddlewareKvBindItem();
                $obj->deserialize($value);
                array_push($this->Binds, $obj);
            }
        }
    }
}
