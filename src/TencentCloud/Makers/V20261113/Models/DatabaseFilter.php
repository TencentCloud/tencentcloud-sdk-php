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
 * 数据库列表过滤条件
 *
 * @method string getName() 获取<p>库名前缀匹配，LIKE 通配符已转义。最长 64</p>
 * @method void setName(string $Name) 设置<p>库名前缀匹配，LIKE 通配符已转义。最长 64</p>
 * @method string getStatus() 获取<p>精确匹配。CREATING、READY、MIGRATING、DELETING、FAILED。不接受 DELETED</p>
 * @method void setStatus(string $Status) 设置<p>精确匹配。CREATING、READY、MIGRATING、DELETING、FAILED。不接受 DELETED</p>
 * @method string getRegion() 获取<p>库地域精确匹配。ap-guangzhou、ap-singapore</p>
 * @method void setRegion(string $Region) 设置<p>库地域精确匹配。ap-guangzhou、ap-singapore</p>
 * @method string getZoneId() 获取<p>站点精确匹配。最长 64</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点精确匹配。最长 64</p>
 */
class DatabaseFilter extends AbstractModel
{
    /**
     * @var string <p>库名前缀匹配，LIKE 通配符已转义。最长 64</p>
     */
    public $Name;

    /**
     * @var string <p>精确匹配。CREATING、READY、MIGRATING、DELETING、FAILED。不接受 DELETED</p>
     */
    public $Status;

    /**
     * @var string <p>库地域精确匹配。ap-guangzhou、ap-singapore</p>
     */
    public $Region;

    /**
     * @var string <p>站点精确匹配。最长 64</p>
     */
    public $ZoneId;

    /**
     * @param string $Name <p>库名前缀匹配，LIKE 通配符已转义。最长 64</p>
     * @param string $Status <p>精确匹配。CREATING、READY、MIGRATING、DELETING、FAILED。不接受 DELETED</p>
     * @param string $Region <p>库地域精确匹配。ap-guangzhou、ap-singapore</p>
     * @param string $ZoneId <p>站点精确匹配。最长 64</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }
    }
}
