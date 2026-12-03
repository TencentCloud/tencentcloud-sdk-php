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
namespace TencentCloud\Config\V20220802\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 资源类型
 *
 * @method string getProduct() 获取<p>产品</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProduct(string $Product) 设置<p>产品</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProductName() 获取<p>产品名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProductName(string $ProductName) 设置<p>产品名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceType() 获取<p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceTypeName() 获取<p>资源类型名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceTypeName(string $ResourceTypeName) 设置<p>资源类型名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUpdateTime() 获取<p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceTypeNameEn() 获取<p>资源类型英文字段</p>
 * @method void setResourceTypeNameEn(string $ResourceTypeNameEn) 设置<p>资源类型英文字段</p>
 * @method string getProductNameEn() 获取<p>产品名称英文字段</p>
 * @method void setProductNameEn(string $ProductNameEn) 设置<p>产品名称英文字段</p>
 */
class UserConfigResource extends AbstractModel
{
    /**
     * @var string <p>产品</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Product;

    /**
     * @var string <p>产品名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProductName;

    /**
     * @var string <p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceType;

    /**
     * @var string <p>资源类型名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceTypeName;

    /**
     * @var string <p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateTime;

    /**
     * @var string <p>资源类型英文字段</p>
     */
    public $ResourceTypeNameEn;

    /**
     * @var string <p>产品名称英文字段</p>
     */
    public $ProductNameEn;

    /**
     * @param string $Product <p>产品</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProductName <p>产品名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceType <p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceTypeName <p>资源类型名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UpdateTime <p>更新时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceTypeNameEn <p>资源类型英文字段</p>
     * @param string $ProductNameEn <p>产品名称英文字段</p>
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceTypeName",$param) and $param["ResourceTypeName"] !== null) {
            $this->ResourceTypeName = $param["ResourceTypeName"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("ResourceTypeNameEn",$param) and $param["ResourceTypeNameEn"] !== null) {
            $this->ResourceTypeNameEn = $param["ResourceTypeNameEn"];
        }

        if (array_key_exists("ProductNameEn",$param) and $param["ProductNameEn"] !== null) {
            $this->ProductNameEn = $param["ProductNameEn"];
        }
    }
}
