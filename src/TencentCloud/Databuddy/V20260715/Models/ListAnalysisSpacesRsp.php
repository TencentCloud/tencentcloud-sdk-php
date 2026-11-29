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
 * 查询分析空间列表响应。分页元数据在前。
 *
 * @method integer getPageNumber() 获取当前页码
 * @method void setPageNumber(integer $PageNumber) 设置当前页码
 * @method integer getPageSize() 获取当前页大小
 * @method void setPageSize(integer $PageSize) 设置当前页大小
 * @method integer getTotalCount() 获取满足条件的总条数
 * @method void setTotalCount(integer $TotalCount) 设置满足条件的总条数
 * @method integer getTotalPageNumber() 获取总页数
 * @method void setTotalPageNumber(integer $TotalPageNumber) 设置总页数
 * @method array getItems() 获取分析空间列表
 * @method void setItems(array $Items) 设置分析空间列表
 */
class ListAnalysisSpacesRsp extends AbstractModel
{
    /**
     * @var integer 当前页码
     */
    public $PageNumber;

    /**
     * @var integer 当前页大小
     */
    public $PageSize;

    /**
     * @var integer 满足条件的总条数
     */
    public $TotalCount;

    /**
     * @var integer 总页数
     */
    public $TotalPageNumber;

    /**
     * @var array 分析空间列表
     */
    public $Items;

    /**
     * @param integer $PageNumber 当前页码
     * @param integer $PageSize 当前页大小
     * @param integer $TotalCount 满足条件的总条数
     * @param integer $TotalPageNumber 总页数
     * @param array $Items 分析空间列表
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
        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("TotalPageNumber",$param) and $param["TotalPageNumber"] !== null) {
            $this->TotalPageNumber = $param["TotalPageNumber"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new AnalysisSpaceListItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
