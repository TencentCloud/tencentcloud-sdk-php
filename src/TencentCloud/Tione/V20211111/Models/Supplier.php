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
 * 待评测模型服务的供应商配置；查询响应只返回 AuthorizationHTTPHeader.Key，不返回 Value
 *
 * @method string getName() 获取供应商名称
 * @method void setName(string $Name) 设置供应商名称
 * @method string getURL() 获取供应商服务地址
 * @method void setURL(string $URL) 设置供应商服务地址
 * @method string getPathSuffix() 获取调用对话补全的 Path 自1.9.9.4起本参数生效
 * @method void setPathSuffix(string $PathSuffix) 设置调用对话补全的 Path 自1.9.9.4起本参数生效
 * @method AuthorizationHTTPHeader getAuthorizationHTTPHeader() 获取查询响应仅返回 Key，不返回 Value。 修改时 Key 非空且 Value 为空表示保留原 Value，Key 与 Value 都为空表示清空鉴权。
 * @method void setAuthorizationHTTPHeader(AuthorizationHTTPHeader $AuthorizationHTTPHeader) 设置查询响应仅返回 Key，不返回 Value。 修改时 Key 非空且 Value 为空表示保留原 Value，Key 与 Value 都为空表示清空鉴权。
 * @method array getAdministratorList() 获取负责人列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAdministratorList(array $AdministratorList) 设置负责人列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getModelInfoList() 获取该供应商下的模型配置列表，至少一个元素
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelInfoList(array $ModelInfoList) 设置该供应商下的模型配置列表，至少一个元素
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSupplierId() 获取创建响应和查询响应返回；修改供应商时必填
 * @method void setSupplierId(string $SupplierId) 设置创建响应和查询响应返回；修改供应商时必填
 * @method UserBriefInfo getCreator() 获取创建者
 * @method void setCreator(UserBriefInfo $Creator) 设置创建者
 * @method string getUpdateTime() 获取更新时间
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间
 * @method string getCreateTime() 获取创建时间
 * @method void setCreateTime(string $CreateTime) 设置创建时间
 */
class Supplier extends AbstractModel
{
    /**
     * @var string 供应商名称
     */
    public $Name;

    /**
     * @var string 供应商服务地址
     */
    public $URL;

    /**
     * @var string 调用对话补全的 Path 自1.9.9.4起本参数生效
     */
    public $PathSuffix;

    /**
     * @var AuthorizationHTTPHeader 查询响应仅返回 Key，不返回 Value。 修改时 Key 非空且 Value 为空表示保留原 Value，Key 与 Value 都为空表示清空鉴权。
     */
    public $AuthorizationHTTPHeader;

    /**
     * @var array 负责人列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AdministratorList;

    /**
     * @var array 该供应商下的模型配置列表，至少一个元素
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelInfoList;

    /**
     * @var string 创建响应和查询响应返回；修改供应商时必填
     */
    public $SupplierId;

    /**
     * @var UserBriefInfo 创建者
     */
    public $Creator;

    /**
     * @var string 更新时间
     */
    public $UpdateTime;

    /**
     * @var string 创建时间
     */
    public $CreateTime;

    /**
     * @param string $Name 供应商名称
     * @param string $URL 供应商服务地址
     * @param string $PathSuffix 调用对话补全的 Path 自1.9.9.4起本参数生效
     * @param AuthorizationHTTPHeader $AuthorizationHTTPHeader 查询响应仅返回 Key，不返回 Value。 修改时 Key 非空且 Value 为空表示保留原 Value，Key 与 Value 都为空表示清空鉴权。
     * @param array $AdministratorList 负责人列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ModelInfoList 该供应商下的模型配置列表，至少一个元素
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SupplierId 创建响应和查询响应返回；修改供应商时必填
     * @param UserBriefInfo $Creator 创建者
     * @param string $UpdateTime 更新时间
     * @param string $CreateTime 创建时间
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("URL",$param) and $param["URL"] !== null) {
            $this->URL = $param["URL"];
        }

        if (array_key_exists("PathSuffix",$param) and $param["PathSuffix"] !== null) {
            $this->PathSuffix = $param["PathSuffix"];
        }

        if (array_key_exists("AuthorizationHTTPHeader",$param) and $param["AuthorizationHTTPHeader"] !== null) {
            $this->AuthorizationHTTPHeader = new AuthorizationHTTPHeader();
            $this->AuthorizationHTTPHeader->deserialize($param["AuthorizationHTTPHeader"]);
        }

        if (array_key_exists("AdministratorList",$param) and $param["AdministratorList"] !== null) {
            $this->AdministratorList = [];
            foreach ($param["AdministratorList"] as $key => $value){
                $obj = new UserBriefInfo();
                $obj->deserialize($value);
                array_push($this->AdministratorList, $obj);
            }
        }

        if (array_key_exists("ModelInfoList",$param) and $param["ModelInfoList"] !== null) {
            $this->ModelInfoList = [];
            foreach ($param["ModelInfoList"] as $key => $value){
                $obj = new EvalModelInfo();
                $obj->deserialize($value);
                array_push($this->ModelInfoList, $obj);
            }
        }

        if (array_key_exists("SupplierId",$param) and $param["SupplierId"] !== null) {
            $this->SupplierId = $param["SupplierId"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = new UserBriefInfo();
            $this->Creator->deserialize($param["Creator"]);
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }
    }
}
