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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型访问组信息
 *
 * @method string getMagId() 获取<p>MAG ID</p>
 * @method void setMagId(string $MagId) 设置<p>MAG ID</p>
 * @method string getName() 获取<p>MAG名字</p>
 * @method void setName(string $Name) 设置<p>MAG名字</p>
 * @method string getDescription() 获取<p>MAG描述</p>
 * @method void setDescription(string $Description) 设置<p>MAG描述</p>
 * @method array getModelNames() 获取<p>模型列表</p>
 * @method void setModelNames(array $ModelNames) 设置<p>模型列表</p>
 * @method integer getModelCount() 获取<p>包含的模型数量</p>
 * @method void setModelCount(integer $ModelCount) 设置<p>包含的模型数量</p>
 * @method integer getReferencedByCount() 获取<p>被引用的授权记录数</p>
 * @method void setReferencedByCount(integer $ReferencedByCount) 设置<p>被引用的授权记录数</p>
 * @method string getCreatedAt() 获取<p>创建时间</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>创建时间</p>
 * @method string getUpdatedAt() 获取<p>修改时间</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>修改时间</p>
 * @method array getAllowedModels() 获取<p>模型 + 供应商明细</p>
 * @method void setAllowedModels(array $AllowedModels) 设置<p>模型 + 供应商明细</p>
 */
class AIGWMAGInfo extends AbstractModel
{
    /**
     * @var string <p>MAG ID</p>
     */
    public $MagId;

    /**
     * @var string <p>MAG名字</p>
     */
    public $Name;

    /**
     * @var string <p>MAG描述</p>
     */
    public $Description;

    /**
     * @var array <p>模型列表</p>
     */
    public $ModelNames;

    /**
     * @var integer <p>包含的模型数量</p>
     */
    public $ModelCount;

    /**
     * @var integer <p>被引用的授权记录数</p>
     */
    public $ReferencedByCount;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>修改时间</p>
     */
    public $UpdatedAt;

    /**
     * @var array <p>模型 + 供应商明细</p>
     */
    public $AllowedModels;

    /**
     * @param string $MagId <p>MAG ID</p>
     * @param string $Name <p>MAG名字</p>
     * @param string $Description <p>MAG描述</p>
     * @param array $ModelNames <p>模型列表</p>
     * @param integer $ModelCount <p>包含的模型数量</p>
     * @param integer $ReferencedByCount <p>被引用的授权记录数</p>
     * @param string $CreatedAt <p>创建时间</p>
     * @param string $UpdatedAt <p>修改时间</p>
     * @param array $AllowedModels <p>模型 + 供应商明细</p>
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
        if (array_key_exists("MagId",$param) and $param["MagId"] !== null) {
            $this->MagId = $param["MagId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ModelNames",$param) and $param["ModelNames"] !== null) {
            $this->ModelNames = $param["ModelNames"];
        }

        if (array_key_exists("ModelCount",$param) and $param["ModelCount"] !== null) {
            $this->ModelCount = $param["ModelCount"];
        }

        if (array_key_exists("ReferencedByCount",$param) and $param["ReferencedByCount"] !== null) {
            $this->ReferencedByCount = $param["ReferencedByCount"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }
    }
}
