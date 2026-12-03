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
 * DescribeSubjectiveEvaluations请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method array getFilters() 获取过滤
 * @method void setFilters(array $Filters) 设置过滤
 * @method integer getOffset() 获取Offset
 * @method void setOffset(integer $Offset) 设置Offset
 * @method integer getLimit() 获取Limit
 * @method void setLimit(integer $Limit) 设置Limit
 * @method array getTagFilters() 获取标签过滤
 * @method void setTagFilters(array $TagFilters) 设置标签过滤
 * @method string getDetailLevel() 获取列表返回粒度 todo(wenxinglai): 后端目前仅校验 DetailLevel；RECORD_BRIEF / RECORD_DETAIL 的差异化返回暂未实现 空字符串或 `NONE`：仅返回每个逻辑任务的 latest execution（默认） `RECORD_BRIEF`：同时返回 ExecutionRecords `RECORD_DETAIL`：同时返回评测详情（TODO：暂未实现，预留枚举值）
 * @method void setDetailLevel(string $DetailLevel) 设置列表返回粒度 todo(wenxinglai): 后端目前仅校验 DetailLevel；RECORD_BRIEF / RECORD_DETAIL 的差异化返回暂未实现 空字符串或 `NONE`：仅返回每个逻辑任务的 latest execution（默认） `RECORD_BRIEF`：同时返回 ExecutionRecords `RECORD_DETAIL`：同时返回评测详情（TODO：暂未实现，预留枚举值）
 */
class DescribeSubjectiveEvaluationsRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var array 过滤
     */
    public $Filters;

    /**
     * @var integer Offset
     */
    public $Offset;

    /**
     * @var integer Limit
     */
    public $Limit;

    /**
     * @var array 标签过滤
     */
    public $TagFilters;

    /**
     * @var string 列表返回粒度 todo(wenxinglai): 后端目前仅校验 DetailLevel；RECORD_BRIEF / RECORD_DETAIL 的差异化返回暂未实现 空字符串或 `NONE`：仅返回每个逻辑任务的 latest execution（默认） `RECORD_BRIEF`：同时返回 ExecutionRecords `RECORD_DETAIL`：同时返回评测详情（TODO：暂未实现，预留枚举值）
     */
    public $DetailLevel;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param array $Filters 过滤
     * @param integer $Offset Offset
     * @param integer $Limit Limit
     * @param array $TagFilters 标签过滤
     * @param string $DetailLevel 列表返回粒度 todo(wenxinglai): 后端目前仅校验 DetailLevel；RECORD_BRIEF / RECORD_DETAIL 的差异化返回暂未实现 空字符串或 `NONE`：仅返回每个逻辑任务的 latest execution（默认） `RECORD_BRIEF`：同时返回 ExecutionRecords `RECORD_DETAIL`：同时返回评测详情（TODO：暂未实现，预留枚举值）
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

        if (array_key_exists("TagFilters",$param) and $param["TagFilters"] !== null) {
            $this->TagFilters = [];
            foreach ($param["TagFilters"] as $key => $value){
                $obj = new TagFilter();
                $obj->deserialize($value);
                array_push($this->TagFilters, $obj);
            }
        }

        if (array_key_exists("DetailLevel",$param) and $param["DetailLevel"] !== null) {
            $this->DetailLevel = $param["DetailLevel"];
        }
    }
}
