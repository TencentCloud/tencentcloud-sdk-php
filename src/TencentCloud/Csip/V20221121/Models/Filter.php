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
 * 列表查询接口采用新filter 接口，直接传给后台供后台查询过滤
 *
 * @method integer getLimit() 获取<p>查询数量限制</p>
 * @method void setLimit(integer $Limit) 设置<p>查询数量限制</p>
 * @method integer getOffset() 获取<p>查询偏移位置</p>
 * @method void setOffset(integer $Offset) 设置<p>查询偏移位置</p>
 * @method string getOrder() 获取<p>排序采用升序还是降序 升:asc 降 desc</p>
 * @method void setOrder(string $Order) 设置<p>排序采用升序还是降序 升:asc 降 desc</p>
 * @method string getBy() 获取<p>需排序的字段</p>
 * @method void setBy(string $By) 设置<p>需排序的字段</p>
 * @method array getFilters() 获取<p>过滤的列及内容</p>
 * @method void setFilters(array $Filters) 设置<p>过滤的列及内容</p>
 * @method string getStartTime() 获取<p>可填无， 日志使用查询时间</p>
 * @method void setStartTime(string $StartTime) 设置<p>可填无， 日志使用查询时间</p>
 * @method string getEndTime() 获取<p>可填无， 日志使用查询时间</p>
 * @method void setEndTime(string $EndTime) 设置<p>可填无， 日志使用查询时间</p>
 */
class Filter extends AbstractModel
{
    /**
     * @var integer <p>查询数量限制</p>
     */
    public $Limit;

    /**
     * @var integer <p>查询偏移位置</p>
     */
    public $Offset;

    /**
     * @var string <p>排序采用升序还是降序 升:asc 降 desc</p>
     */
    public $Order;

    /**
     * @var string <p>需排序的字段</p>
     */
    public $By;

    /**
     * @var array <p>过滤的列及内容</p>
     */
    public $Filters;

    /**
     * @var string <p>可填无， 日志使用查询时间</p>
     */
    public $StartTime;

    /**
     * @var string <p>可填无， 日志使用查询时间</p>
     */
    public $EndTime;

    /**
     * @param integer $Limit <p>查询数量限制</p>
     * @param integer $Offset <p>查询偏移位置</p>
     * @param string $Order <p>排序采用升序还是降序 升:asc 降 desc</p>
     * @param string $By <p>需排序的字段</p>
     * @param array $Filters <p>过滤的列及内容</p>
     * @param string $StartTime <p>可填无， 日志使用查询时间</p>
     * @param string $EndTime <p>可填无， 日志使用查询时间</p>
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
        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("By",$param) and $param["By"] !== null) {
            $this->By = $param["By"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new WhereFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }
    }
}
