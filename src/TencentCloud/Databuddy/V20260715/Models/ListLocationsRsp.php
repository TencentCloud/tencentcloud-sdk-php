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
 * 分页查询存储位置列表响应
 *
 * @method array getLocations() 获取存储位置详情列表（Deprecated: 请使用 Items，平铺含订阅状态；前端切换完成后移除）
 * @method void setLocations(array $Locations) 设置存储位置详情列表（Deprecated: 请使用 Items，平铺含订阅状态；前端切换完成后移除）
 * @method integer getTotalCount() 获取结果总条数
 * @method void setTotalCount(integer $TotalCount) 设置结果总条数
 * @method string getSnapshotId() 获取快照ID
 * @method void setSnapshotId(string $SnapshotId) 设置快照ID
 * @method array getItems() 获取存储位置 + 订阅平铺列表（与 Locations 同序同长，前端优先使用本字段）；订阅状态判断：FileEventSubscription 非空即已开启
 * @method void setItems(array $Items) 设置存储位置 + 订阅平铺列表（与 Locations 同序同长，前端优先使用本字段）；订阅状态判断：FileEventSubscription 非空即已开启
 * @method integer getPageNumber() 获取当前页码，与请求 PageNumber 一致，从1开始；请求未设置时回填默认值1
 * @method void setPageNumber(integer $PageNumber) 设置当前页码，与请求 PageNumber 一致，从1开始；请求未设置时回填默认值1
 * @method integer getPageSize() 获取当前页大小，与请求 PageSize 一致；请求未设置时回填默认值10
 * @method void setPageSize(integer $PageSize) 设置当前页大小，与请求 PageSize 一致；请求未设置时回填默认值10
 */
class ListLocationsRsp extends AbstractModel
{
    /**
     * @var array 存储位置详情列表（Deprecated: 请使用 Items，平铺含订阅状态；前端切换完成后移除）
     */
    public $Locations;

    /**
     * @var integer 结果总条数
     */
    public $TotalCount;

    /**
     * @var string 快照ID
     */
    public $SnapshotId;

    /**
     * @var array 存储位置 + 订阅平铺列表（与 Locations 同序同长，前端优先使用本字段）；订阅状态判断：FileEventSubscription 非空即已开启
     */
    public $Items;

    /**
     * @var integer 当前页码，与请求 PageNumber 一致，从1开始；请求未设置时回填默认值1
     */
    public $PageNumber;

    /**
     * @var integer 当前页大小，与请求 PageSize 一致；请求未设置时回填默认值10
     */
    public $PageSize;

    /**
     * @param array $Locations 存储位置详情列表（Deprecated: 请使用 Items，平铺含订阅状态；前端切换完成后移除）
     * @param integer $TotalCount 结果总条数
     * @param string $SnapshotId 快照ID
     * @param array $Items 存储位置 + 订阅平铺列表（与 Locations 同序同长，前端优先使用本字段）；订阅状态判断：FileEventSubscription 非空即已开启
     * @param integer $PageNumber 当前页码，与请求 PageNumber 一致，从1开始；请求未设置时回填默认值1
     * @param integer $PageSize 当前页大小，与请求 PageSize 一致；请求未设置时回填默认值10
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
        if (array_key_exists("Locations",$param) and $param["Locations"] !== null) {
            $this->Locations = [];
            foreach ($param["Locations"] as $key => $value){
                $obj = new LocationInfo();
                $obj->deserialize($value);
                array_push($this->Locations, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new ListLocationItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }
    }
}
