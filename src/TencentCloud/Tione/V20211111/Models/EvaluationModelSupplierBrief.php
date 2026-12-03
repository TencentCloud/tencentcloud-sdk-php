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
 * 模型视图中的非敏感供应商摘要
 *
 * @method string getSupplierId() 获取供应商 ID
 * @method void setSupplierId(string $SupplierId) 设置供应商 ID
 * @method string getName() 获取供应商名称
 * @method void setName(string $Name) 设置供应商名称
 * @method string getURL() 获取供应商服务地址
 * @method void setURL(string $URL) 设置供应商服务地址
 * @method string getPathSuffix() 获取调用对话补全的 Path
 * @method void setPathSuffix(string $PathSuffix) 设置调用对话补全的 Path
 * @method array getAdministratorList() 获取供应商负责人列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAdministratorList(array $AdministratorList) 设置供应商负责人列表
注意：此字段可能返回 null，表示取不到有效值。
 */
class EvaluationModelSupplierBrief extends AbstractModel
{
    /**
     * @var string 供应商 ID
     */
    public $SupplierId;

    /**
     * @var string 供应商名称
     */
    public $Name;

    /**
     * @var string 供应商服务地址
     */
    public $URL;

    /**
     * @var string 调用对话补全的 Path
     */
    public $PathSuffix;

    /**
     * @var array 供应商负责人列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AdministratorList;

    /**
     * @param string $SupplierId 供应商 ID
     * @param string $Name 供应商名称
     * @param string $URL 供应商服务地址
     * @param string $PathSuffix 调用对话补全的 Path
     * @param array $AdministratorList 供应商负责人列表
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
        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("URL",$param) and $param["URL"] !== null) {
            $this->URL = $param["URL"];
        }

        if (array_key_exists("PathSuffix",$param) and $param["PathSuffix"] !== null) {
            $this->PathSuffix = $param["PathSuffix"];
        }

        if (array_key_exists("AdministratorList",$param) and $param["AdministratorList"] !== null) {
            $this->AdministratorList = [];
            foreach ($param["AdministratorList"] as $key => $value){
                $obj = new UserBriefInfo();
                $obj->deserialize($value);
                array_push($this->AdministratorList, $obj);
            }
        }
    }
}
