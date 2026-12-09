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
 * DescribeDatabaseObjects请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
 * @method string getDatabaseId() 获取<p>库 ID。库必须 READY</p>
 * @method void setDatabaseId(string $DatabaseId) 设置<p>库 ID。库必须 READY</p>
 */
class DescribeDatabaseObjectsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
     */
    public $ZoneId;

    /**
     * @var string <p>库 ID。库必须 READY</p>
     */
    public $DatabaseId;

    /**
     * @param string $ZoneId <p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
     * @param string $DatabaseId <p>库 ID。库必须 READY</p>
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

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }
    }
}
