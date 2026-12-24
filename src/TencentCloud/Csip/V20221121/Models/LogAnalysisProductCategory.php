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
 * 日志分类
 *
 * @method string getProduct() 获取产品名
 * @method void setProduct(string $Product) 设置产品名
 * @method string getProductName() 获取产品名
 * @method void setProductName(string $ProductName) 设置产品名
 * @method string getLogCategory() 获取产品分类
 * @method void setLogCategory(string $LogCategory) 设置产品分类
 * @method string getLogCategoryName() 获取产品分类名称
 * @method void setLogCategoryName(string $LogCategoryName) 设置产品分类名称
 * @method array getLogSubCategory() 获取产品子分类
 * @method void setLogSubCategory(array $LogSubCategory) 设置产品子分类
 */
class LogAnalysisProductCategory extends AbstractModel
{
    /**
     * @var string 产品名
     */
    public $Product;

    /**
     * @var string 产品名
     */
    public $ProductName;

    /**
     * @var string 产品分类
     */
    public $LogCategory;

    /**
     * @var string 产品分类名称
     */
    public $LogCategoryName;

    /**
     * @var array 产品子分类
     */
    public $LogSubCategory;

    /**
     * @param string $Product 产品名
     * @param string $ProductName 产品名
     * @param string $LogCategory 产品分类
     * @param string $LogCategoryName 产品分类名称
     * @param array $LogSubCategory 产品子分类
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("LogCategory",$param) and $param["LogCategory"] !== null) {
            $this->LogCategory = $param["LogCategory"];
        }

        if (array_key_exists("LogCategoryName",$param) and $param["LogCategoryName"] !== null) {
            $this->LogCategoryName = $param["LogCategoryName"];
        }

        if (array_key_exists("LogSubCategory",$param) and $param["LogSubCategory"] !== null) {
            $this->LogSubCategory = [];
            foreach ($param["LogSubCategory"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->LogSubCategory, $obj);
            }
        }
    }
}
