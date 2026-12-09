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
 * DescribeDatabases请求参数结构体
 *
 * @method string getZoneId() 获取<p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
 * @method void setZoneId(string $ZoneId) 设置<p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
 * @method integer getPageNumber() 获取<p>页码，从 1 起。不传 PageSize 时被忽略</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码，从 1 起。不传 PageSize 时被忽略</p>
 * @method integer getPageSize() 获取<p>每页条数，1~100。不传则返回全部</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页条数，1~100。不传则返回全部</p>
 * @method DatabaseFilter getFilters() 获取<p>过滤条件。一个对象</p>
 * @method void setFilters(DatabaseFilter $Filters) 设置<p>过滤条件。一个对象</p>
 */
class DescribeDatabasesRequest extends AbstractModel
{
    /**
     * @var string <p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
     */
    public $ZoneId;

    /**
     * @var integer <p>页码，从 1 起。不传 PageSize 时被忽略</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页条数，1~100。不传则返回全部</p>
     */
    public $PageSize;

    /**
     * @var DatabaseFilter <p>过滤条件。一个对象</p>
     */
    public $Filters;

    /**
     * @param string $ZoneId <p>Makers 站点 ID。站点守卫用来确认站点属于当前账号</p>
     * @param integer $PageNumber <p>页码，从 1 起。不传 PageSize 时被忽略</p>
     * @param integer $PageSize <p>每页条数，1~100。不传则返回全部</p>
     * @param DatabaseFilter $Filters <p>过滤条件。一个对象</p>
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

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = new DatabaseFilter();
            $this->Filters->deserialize($param["Filters"]);
        }
    }
}
