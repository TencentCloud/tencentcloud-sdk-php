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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 一致性对比对象配置
 *
 * @method string getObjectMode() 获取<p>对象模式 整实例-all,部分对象-partial</p>
 * @method void setObjectMode(string $ObjectMode) 设置<p>对象模式 整实例-all,部分对象-partial</p>
 * @method array getObjectItems() 获取<p>对象列表</p>
 * @method void setObjectItems(array $ObjectItems) 设置<p>对象列表</p>
 * @method array getAdvancedObjects() 获取<p>高级对象类型，目前只支持mongodb链路。如index(索引),shardkey(片键),schema(库表)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAdvancedObjects(array $AdvancedObjects) 设置<p>高级对象类型，目前只支持mongodb链路。如index(索引),shardkey(片键),schema(库表)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getExtraAttr() 获取<p>透传额外参数，支持redis链路在一致性校验时可设置迁移过滤规则的子集。透传示例：<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixCollect&quot;,    //需要校验的key前缀，集合元素必须小于等于配置迁移任务中PrefixCollect元素，若不传默认为PrefixCollect<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2"]&quot;    //key前缀值，值为array字符串<br>},<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixFilter&quot;,    //校验时需要过滤的key前缀，集合元素必须大于等于配置迁移任务中PrefixFilter元素，若不传默认为PrefixFilter<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2","prefix-3","prefix-4"]&quot;    //key前缀值，值为array字符串<br>}</p>
 * @method void setExtraAttr(array $ExtraAttr) 设置<p>透传额外参数，支持redis链路在一致性校验时可设置迁移过滤规则的子集。透传示例：<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixCollect&quot;,    //需要校验的key前缀，集合元素必须小于等于配置迁移任务中PrefixCollect元素，若不传默认为PrefixCollect<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2"]&quot;    //key前缀值，值为array字符串<br>},<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixFilter&quot;,    //校验时需要过滤的key前缀，集合元素必须大于等于配置迁移任务中PrefixFilter元素，若不传默认为PrefixFilter<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2","prefix-3","prefix-4"]&quot;    //key前缀值，值为array字符串<br>}</p>
 */
class CompareObject extends AbstractModel
{
    /**
     * @var string <p>对象模式 整实例-all,部分对象-partial</p>
     */
    public $ObjectMode;

    /**
     * @var array <p>对象列表</p>
     */
    public $ObjectItems;

    /**
     * @var array <p>高级对象类型，目前只支持mongodb链路。如index(索引),shardkey(片键),schema(库表)</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AdvancedObjects;

    /**
     * @var array <p>透传额外参数，支持redis链路在一致性校验时可设置迁移过滤规则的子集。透传示例：<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixCollect&quot;,    //需要校验的key前缀，集合元素必须小于等于配置迁移任务中PrefixCollect元素，若不传默认为PrefixCollect<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2"]&quot;    //key前缀值，值为array字符串<br>},<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixFilter&quot;,    //校验时需要过滤的key前缀，集合元素必须大于等于配置迁移任务中PrefixFilter元素，若不传默认为PrefixFilter<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2","prefix-3","prefix-4"]&quot;    //key前缀值，值为array字符串<br>}</p>
     */
    public $ExtraAttr;

    /**
     * @param string $ObjectMode <p>对象模式 整实例-all,部分对象-partial</p>
     * @param array $ObjectItems <p>对象列表</p>
     * @param array $AdvancedObjects <p>高级对象类型，目前只支持mongodb链路。如index(索引),shardkey(片键),schema(库表)</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ExtraAttr <p>透传额外参数，支持redis链路在一致性校验时可设置迁移过滤规则的子集。透传示例：<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixCollect&quot;,    //需要校验的key前缀，集合元素必须小于等于配置迁移任务中PrefixCollect元素，若不传默认为PrefixCollect<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2"]&quot;    //key前缀值，值为array字符串<br>},<br>{<br>    &quot;Key&quot;: &quot;ComparePrefixFilter&quot;,    //校验时需要过滤的key前缀，集合元素必须大于等于配置迁移任务中PrefixFilter元素，若不传默认为PrefixFilter<br>    &quot;Value&quot;: &quot;["prefix-1","prefix-2","prefix-3","prefix-4"]&quot;    //key前缀值，值为array字符串<br>}</p>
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
        if (array_key_exists("ObjectMode",$param) and $param["ObjectMode"] !== null) {
            $this->ObjectMode = $param["ObjectMode"];
        }

        if (array_key_exists("ObjectItems",$param) and $param["ObjectItems"] !== null) {
            $this->ObjectItems = [];
            foreach ($param["ObjectItems"] as $key => $value){
                $obj = new CompareObjectItem();
                $obj->deserialize($value);
                array_push($this->ObjectItems, $obj);
            }
        }

        if (array_key_exists("AdvancedObjects",$param) and $param["AdvancedObjects"] !== null) {
            $this->AdvancedObjects = $param["AdvancedObjects"];
        }

        if (array_key_exists("ExtraAttr",$param) and $param["ExtraAttr"] !== null) {
            $this->ExtraAttr = [];
            foreach ($param["ExtraAttr"] as $key => $value){
                $obj = new CompareKeyValuePairOpt();
                $obj->deserialize($value);
                array_push($this->ExtraAttr, $obj);
            }
        }
    }
}
