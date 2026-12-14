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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 日志附加信息
 *
 * @method array getSourceFields() 获取<p>系统来源字段，系统自动获取对应值。可选值：uin、region、topic_id、logset_id</p>
 * @method void setSourceFields(array $SourceFields) 设置<p>系统来源字段，系统自动获取对应值。可选值：uin、region、topic_id、logset_id</p>
 * @method array getCustomFields() 获取<p>自定义字段键值对。</p><p>入参限制：最多可以创建5个自定义字段键值对；自定义字段名非空、同一任务内不重复、不得与已选来源字段 Key 重复。</p>
 * @method void setCustomFields(array $CustomFields) 设置<p>自定义字段键值对。</p><p>入参限制：最多可以创建5个自定义字段键值对；自定义字段名非空、同一任务内不重复、不得与已选来源字段 Key 重复。</p>
 */
class AppendFieldConfigInfo extends AbstractModel
{
    /**
     * @var array <p>系统来源字段，系统自动获取对应值。可选值：uin、region、topic_id、logset_id</p>
     */
    public $SourceFields;

    /**
     * @var array <p>自定义字段键值对。</p><p>入参限制：最多可以创建5个自定义字段键值对；自定义字段名非空、同一任务内不重复、不得与已选来源字段 Key 重复。</p>
     */
    public $CustomFields;

    /**
     * @param array $SourceFields <p>系统来源字段，系统自动获取对应值。可选值：uin、region、topic_id、logset_id</p>
     * @param array $CustomFields <p>自定义字段键值对。</p><p>入参限制：最多可以创建5个自定义字段键值对；自定义字段名非空、同一任务内不重复、不得与已选来源字段 Key 重复。</p>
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
        if (array_key_exists("SourceFields",$param) and $param["SourceFields"] !== null) {
            $this->SourceFields = $param["SourceFields"];
        }

        if (array_key_exists("CustomFields",$param) and $param["CustomFields"] !== null) {
            $this->CustomFields = [];
            foreach ($param["CustomFields"] as $key => $value){
                $obj = new CustomField();
                $obj->deserialize($value);
                array_push($this->CustomFields, $obj);
            }
        }
    }
}
