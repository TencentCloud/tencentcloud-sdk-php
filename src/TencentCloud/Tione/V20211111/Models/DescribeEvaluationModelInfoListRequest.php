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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeEvaluationModelInfoList请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getMode() 获取查询视图：BY_SUPPLIER 按供应商聚合，BY_MODEL 按模型记录平铺
 * @method void setMode(string $Mode) 设置查询视图：BY_SUPPLIER 按供应商聚合，BY_MODEL 按模型记录平铺
 * @method array getFilters() 获取Filter.Name: - Supplier 供应商名称 - ModelName 模型名称 - SupplierId 供应商ID - ModelInfoId 模型ID
 * @method void setFilters(array $Filters) 设置Filter.Name: - Supplier 供应商名称 - ModelName 模型名称 - SupplierId 供应商ID - ModelInfoId 模型ID
 * @method integer getOffset() 获取分页偏移量，默认 0
 * @method void setOffset(integer $Offset) 设置分页偏移量，默认 0
 * @method integer getLimit() 获取分页大小，取值范围 (0, 1000]
 * @method void setLimit(integer $Limit) 设置分页大小，取值范围 (0, 1000]
 */
class DescribeEvaluationModelInfoListRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string 查询视图：BY_SUPPLIER 按供应商聚合，BY_MODEL 按模型记录平铺
     */
    public $Mode;

    /**
     * @var array Filter.Name: - Supplier 供应商名称 - ModelName 模型名称 - SupplierId 供应商ID - ModelInfoId 模型ID
     */
    public $Filters;

    /**
     * @var integer 分页偏移量，默认 0
     */
    public $Offset;

    /**
     * @var integer 分页大小，取值范围 (0, 1000]
     */
    public $Limit;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $Mode 查询视图：BY_SUPPLIER 按供应商聚合，BY_MODEL 按模型记录平铺
     * @param array $Filters Filter.Name: - Supplier 供应商名称 - ModelName 模型名称 - SupplierId 供应商ID - ModelInfoId 模型ID
     * @param integer $Offset 分页偏移量，默认 0
     * @param integer $Limit 分页大小，取值范围 (0, 1000]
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
