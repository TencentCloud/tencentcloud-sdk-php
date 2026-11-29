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
 * 查询标签列表响应
 *
 * @method string getMessage() 获取响应消息
 * @method void setMessage(string $Message) 设置响应消息
 * @method array getItems() 获取标签列表
 * @method void setItems(array $Items) 设置标签列表
 * @method integer getTotalCount() 获取满足查询条件的数据总条数
 * @method void setTotalCount(integer $TotalCount) 设置满足查询条件的数据总条数
 * @method integer getPageNumber() 获取当前请求的数据页数
 * @method void setPageNumber(integer $PageNumber) 设置当前请求的数据页数
 * @method integer getPageSize() 获取当前请求的数据页条数
 * @method void setPageSize(integer $PageSize) 设置当前请求的数据页条数
 * @method integer getTotalPageNumber() 获取满足查询条件的数据总页数
 * @method void setTotalPageNumber(integer $TotalPageNumber) 设置满足查询条件的数据总页数
 */
class ListTagsRsp extends AbstractModel
{
    /**
     * @var string 响应消息
     */
    public $Message;

    /**
     * @var array 标签列表
     */
    public $Items;

    /**
     * @var integer 满足查询条件的数据总条数
     */
    public $TotalCount;

    /**
     * @var integer 当前请求的数据页数
     */
    public $PageNumber;

    /**
     * @var integer 当前请求的数据页条数
     */
    public $PageSize;

    /**
     * @var integer 满足查询条件的数据总页数
     */
    public $TotalPageNumber;

    /**
     * @param string $Message 响应消息
     * @param array $Items 标签列表
     * @param integer $TotalCount 满足查询条件的数据总条数
     * @param integer $PageNumber 当前请求的数据页数
     * @param integer $PageSize 当前请求的数据页条数
     * @param integer $TotalPageNumber 满足查询条件的数据总页数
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
        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new TagItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("TotalPageNumber",$param) and $param["TotalPageNumber"] !== null) {
            $this->TotalPageNumber = $param["TotalPageNumber"];
        }
    }
}
