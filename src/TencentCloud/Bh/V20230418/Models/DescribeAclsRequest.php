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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAcls请求参数结构体
 *
 * @method array getIdSet() 获取<p>访问权限ID集合</p>
 * @method void setIdSet(array $IdSet) 设置<p>访问权限ID集合</p>
 * @method string getName() 获取<p>访问权限名称，模糊查询，最长64字符</p>
 * @method void setName(string $Name) 设置<p>访问权限名称，模糊查询，最长64字符</p>
 * @method integer getOffset() 获取<p>分页偏移位置，默认值为0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移位置，默认值为0</p>
 * @method integer getLimit() 获取<p>每页条目数量，默认20，最大500</p>
 * @method void setLimit(integer $Limit) 设置<p>每页条目数量，默认20，最大500</p>
 * @method boolean getExact() 获取<p>是否根据Name进行精确查询，默认值false</p>
 * @method void setExact(boolean $Exact) 设置<p>是否根据Name进行精确查询，默认值false</p>
 * @method array getAuthorizedUserIdSet() 获取<p>有访问权限的用户ID集合</p>
 * @method void setAuthorizedUserIdSet(array $AuthorizedUserIdSet) 设置<p>有访问权限的用户ID集合</p>
 * @method array getAuthorizedDeviceIdSet() 获取<p>有访问权限的资产ID集合</p>
 * @method void setAuthorizedDeviceIdSet(array $AuthorizedDeviceIdSet) 设置<p>有访问权限的资产ID集合</p>
 * @method array getAuthorizedAppAssetIdSet() 获取<p>有访问权限的应用资产ID集合</p>
 * @method void setAuthorizedAppAssetIdSet(array $AuthorizedAppAssetIdSet) 设置<p>有访问权限的应用资产ID集合</p>
 * @method integer getStatus() 获取<p>访问权限状态</p><p>枚举值：</p><ul><li>0： 所有状态</li><li>1： 已生效</li><li>2： 未生效</li><li>3： 已过期</li></ul><p>默认值：0</p>
 * @method void setStatus(integer $Status) 设置<p>访问权限状态</p><p>枚举值：</p><ul><li>0： 所有状态</li><li>1： 已生效</li><li>2： 未生效</li><li>3： 已过期</li></ul><p>默认值：0</p>
 * @method array getStatusSet() 获取<p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
 * @method void setStatusSet(array $StatusSet) 设置<p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
 * @method string getDepartmentId() 获取<p>部门ID，用于过滤属于某个部门的访问权限</p>
 * @method void setDepartmentId(string $DepartmentId) 设置<p>部门ID，用于过滤属于某个部门的访问权限</p>
 * @method boolean getExactAccount() 获取<p>是否根据AuthorizedDeviceIdSet,对资产账号进行精确匹配，默认false, 设置true时，确保AuthorizedDeviceIdSet只有一个元素</p>
 * @method void setExactAccount(boolean $ExactAccount) 设置<p>是否根据AuthorizedDeviceIdSet,对资产账号进行精确匹配，默认false, 设置true时，确保AuthorizedDeviceIdSet只有一个元素</p>
 * @method array getFilters() 获取<p>过滤数组</p>
 * @method void setFilters(array $Filters) 设置<p>过滤数组</p>
 */
class DescribeAclsRequest extends AbstractModel
{
    /**
     * @var array <p>访问权限ID集合</p>
     */
    public $IdSet;

    /**
     * @var string <p>访问权限名称，模糊查询，最长64字符</p>
     */
    public $Name;

    /**
     * @var integer <p>分页偏移位置，默认值为0</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页条目数量，默认20，最大500</p>
     */
    public $Limit;

    /**
     * @var boolean <p>是否根据Name进行精确查询，默认值false</p>
     */
    public $Exact;

    /**
     * @var array <p>有访问权限的用户ID集合</p>
     */
    public $AuthorizedUserIdSet;

    /**
     * @var array <p>有访问权限的资产ID集合</p>
     */
    public $AuthorizedDeviceIdSet;

    /**
     * @var array <p>有访问权限的应用资产ID集合</p>
     */
    public $AuthorizedAppAssetIdSet;

    /**
     * @var integer <p>访问权限状态</p><p>枚举值：</p><ul><li>0： 所有状态</li><li>1： 已生效</li><li>2： 未生效</li><li>3： 已过期</li></ul><p>默认值：0</p>
     */
    public $Status;

    /**
     * @var array <p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
     */
    public $StatusSet;

    /**
     * @var string <p>部门ID，用于过滤属于某个部门的访问权限</p>
     */
    public $DepartmentId;

    /**
     * @var boolean <p>是否根据AuthorizedDeviceIdSet,对资产账号进行精确匹配，默认false, 设置true时，确保AuthorizedDeviceIdSet只有一个元素</p>
     */
    public $ExactAccount;

    /**
     * @var array <p>过滤数组</p>
     */
    public $Filters;

    /**
     * @param array $IdSet <p>访问权限ID集合</p>
     * @param string $Name <p>访问权限名称，模糊查询，最长64字符</p>
     * @param integer $Offset <p>分页偏移位置，默认值为0</p>
     * @param integer $Limit <p>每页条目数量，默认20，最大500</p>
     * @param boolean $Exact <p>是否根据Name进行精确查询，默认值false</p>
     * @param array $AuthorizedUserIdSet <p>有访问权限的用户ID集合</p>
     * @param array $AuthorizedDeviceIdSet <p>有访问权限的资产ID集合</p>
     * @param array $AuthorizedAppAssetIdSet <p>有访问权限的应用资产ID集合</p>
     * @param integer $Status <p>访问权限状态</p><p>枚举值：</p><ul><li>0： 所有状态</li><li>1： 已生效</li><li>2： 未生效</li><li>3： 已过期</li></ul><p>默认值：0</p>
     * @param array $StatusSet <p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
     * @param string $DepartmentId <p>部门ID，用于过滤属于某个部门的访问权限</p>
     * @param boolean $ExactAccount <p>是否根据AuthorizedDeviceIdSet,对资产账号进行精确匹配，默认false, 设置true时，确保AuthorizedDeviceIdSet只有一个元素</p>
     * @param array $Filters <p>过滤数组</p>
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
        if (array_key_exists("IdSet",$param) and $param["IdSet"] !== null) {
            $this->IdSet = $param["IdSet"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Exact",$param) and $param["Exact"] !== null) {
            $this->Exact = $param["Exact"];
        }

        if (array_key_exists("AuthorizedUserIdSet",$param) and $param["AuthorizedUserIdSet"] !== null) {
            $this->AuthorizedUserIdSet = $param["AuthorizedUserIdSet"];
        }

        if (array_key_exists("AuthorizedDeviceIdSet",$param) and $param["AuthorizedDeviceIdSet"] !== null) {
            $this->AuthorizedDeviceIdSet = $param["AuthorizedDeviceIdSet"];
        }

        if (array_key_exists("AuthorizedAppAssetIdSet",$param) and $param["AuthorizedAppAssetIdSet"] !== null) {
            $this->AuthorizedAppAssetIdSet = $param["AuthorizedAppAssetIdSet"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StatusSet",$param) and $param["StatusSet"] !== null) {
            $this->StatusSet = $param["StatusSet"];
        }

        if (array_key_exists("DepartmentId",$param) and $param["DepartmentId"] !== null) {
            $this->DepartmentId = $param["DepartmentId"];
        }

        if (array_key_exists("ExactAccount",$param) and $param["ExactAccount"] !== null) {
            $this->ExactAccount = $param["ExactAccount"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
