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
 * ListSemanticModels响应
 *
 * @method array getModels() 获取模型列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置模型列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalCount() 获取总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalCount(integer $TotalCount) 设置总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPageNumber() 获取页码
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPageNumber(integer $PageNumber) 设置页码
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPageSize() 获取每页大小
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPageSize(integer $PageSize) 设置每页大小
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPublishTotalCount() 获取已发布总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishTotalCount(integer $PublishTotalCount) 设置已发布总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getDisableTotalCount() 获取已下线总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDisableTotalCount(integer $DisableTotalCount) 设置已下线总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalPageNumber() 获取满足查询条件的数据总页数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalPageNumber(integer $TotalPageNumber) 设置满足查询条件的数据总页数
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getItems() 获取模型列表，与 Models 字段内容相同
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setItems(array $Items) 设置模型列表，与 Models 字段内容相同
注意：此字段可能返回 null，表示取不到有效值。
 */
class ListSemanticModelsRsp extends AbstractModel
{
    /**
     * @var array 模型列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var integer 总数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalCount;

    /**
     * @var integer 页码
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PageNumber;

    /**
     * @var integer 每页大小
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PageSize;

    /**
     * @var integer 已发布总数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishTotalCount;

    /**
     * @var integer 已下线总数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DisableTotalCount;

    /**
     * @var integer 满足查询条件的数据总页数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalPageNumber;

    /**
     * @var array 模型列表，与 Models 字段内容相同
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Items;

    /**
     * @param array $Models 模型列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalCount 总数
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PageNumber 页码
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PageSize 每页大小
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PublishTotalCount 已发布总数
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $DisableTotalCount 已下线总数
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalPageNumber 满足查询条件的数据总页数
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Items 模型列表，与 Models 字段内容相同
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new SemanticModelVO();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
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

        if (array_key_exists("PublishTotalCount",$param) and $param["PublishTotalCount"] !== null) {
            $this->PublishTotalCount = $param["PublishTotalCount"];
        }

        if (array_key_exists("DisableTotalCount",$param) and $param["DisableTotalCount"] !== null) {
            $this->DisableTotalCount = $param["DisableTotalCount"];
        }

        if (array_key_exists("TotalPageNumber",$param) and $param["TotalPageNumber"] !== null) {
            $this->TotalPageNumber = $param["TotalPageNumber"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new SemanticModelVO();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
