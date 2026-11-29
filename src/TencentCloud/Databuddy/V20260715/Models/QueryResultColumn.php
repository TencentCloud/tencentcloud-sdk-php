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
 * SQL脚本运行结果字段信息
 *
 * @method string getColumnName() 获取字段名称
 * @method void setColumnName(string $ColumnName) 设置字段名称
 * @method string getColumnType() 获取字段类型
 * @method void setColumnType(string $ColumnType) 设置字段类型
 * @method string getComment() 获取字段注释（可选）
 * @method void setComment(string $Comment) 设置字段注释（可选）
 */
class QueryResultColumn extends AbstractModel
{
    /**
     * @var string 字段名称
     */
    public $ColumnName;

    /**
     * @var string 字段类型
     */
    public $ColumnType;

    /**
     * @var string 字段注释（可选）
     */
    public $Comment;

    /**
     * @param string $ColumnName 字段名称
     * @param string $ColumnType 字段类型
     * @param string $Comment 字段注释（可选）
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
        if (array_key_exists("ColumnName",$param) and $param["ColumnName"] !== null) {
            $this->ColumnName = $param["ColumnName"];
        }

        if (array_key_exists("ColumnType",$param) and $param["ColumnType"] !== null) {
            $this->ColumnType = $param["ColumnType"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }
    }
}
