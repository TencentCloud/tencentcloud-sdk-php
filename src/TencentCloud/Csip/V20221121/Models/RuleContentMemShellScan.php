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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 内存马扫描放行规则内容：5 个匹配字段的正则（空表示不限制该字段），字段间按 LogicalSymbol 组合；至少填写一个
 *
 * @method integer getLogicalSymbol() 获取<p>内存马扫描规则匹配字段逻辑符</p><p>枚举值：</p><ul><li>0： 表示and，已填写的正则全部命中</li><li>1： 表示or，已填写的正则任一命中</li></ul>
 * @method void setLogicalSymbol(integer $LogicalSymbol) 设置<p>内存马扫描规则匹配字段逻辑符</p><p>枚举值：</p><ul><li>0： 表示and，已填写的正则全部命中</li><li>1： 表示or，已填写的正则任一命中</li></ul>
 * @method string getClassNameRegexp() 获取<p>类名匹配正则</p>
 * @method void setClassNameRegexp(string $ClassNameRegexp) 设置<p>类名匹配正则</p>
 * @method string getSuperClassNameRegexp() 获取<p>父类名匹配正则</p>
 * @method void setSuperClassNameRegexp(string $SuperClassNameRegexp) 设置<p>父类名匹配正则</p>
 * @method string getInterfacesRegexp() 获取<p>继承的接口匹配正则</p>
 * @method void setInterfacesRegexp(string $InterfacesRegexp) 设置<p>继承的接口匹配正则</p>
 * @method string getAnnotationsRegexp() 获取<p>注释匹配正则</p>
 * @method void setAnnotationsRegexp(string $AnnotationsRegexp) 设置<p>注释匹配正则</p>
 * @method string getLoaderClassNameRegexp() 获取<p>所属类加载器</p>
 * @method void setLoaderClassNameRegexp(string $LoaderClassNameRegexp) 设置<p>所属类加载器</p>
 */
class RuleContentMemShellScan extends AbstractModel
{
    /**
     * @var integer <p>内存马扫描规则匹配字段逻辑符</p><p>枚举值：</p><ul><li>0： 表示and，已填写的正则全部命中</li><li>1： 表示or，已填写的正则任一命中</li></ul>
     */
    public $LogicalSymbol;

    /**
     * @var string <p>类名匹配正则</p>
     */
    public $ClassNameRegexp;

    /**
     * @var string <p>父类名匹配正则</p>
     */
    public $SuperClassNameRegexp;

    /**
     * @var string <p>继承的接口匹配正则</p>
     */
    public $InterfacesRegexp;

    /**
     * @var string <p>注释匹配正则</p>
     */
    public $AnnotationsRegexp;

    /**
     * @var string <p>所属类加载器</p>
     */
    public $LoaderClassNameRegexp;

    /**
     * @param integer $LogicalSymbol <p>内存马扫描规则匹配字段逻辑符</p><p>枚举值：</p><ul><li>0： 表示and，已填写的正则全部命中</li><li>1： 表示or，已填写的正则任一命中</li></ul>
     * @param string $ClassNameRegexp <p>类名匹配正则</p>
     * @param string $SuperClassNameRegexp <p>父类名匹配正则</p>
     * @param string $InterfacesRegexp <p>继承的接口匹配正则</p>
     * @param string $AnnotationsRegexp <p>注释匹配正则</p>
     * @param string $LoaderClassNameRegexp <p>所属类加载器</p>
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
        if (array_key_exists("LogicalSymbol",$param) and $param["LogicalSymbol"] !== null) {
            $this->LogicalSymbol = $param["LogicalSymbol"];
        }

        if (array_key_exists("ClassNameRegexp",$param) and $param["ClassNameRegexp"] !== null) {
            $this->ClassNameRegexp = $param["ClassNameRegexp"];
        }

        if (array_key_exists("SuperClassNameRegexp",$param) and $param["SuperClassNameRegexp"] !== null) {
            $this->SuperClassNameRegexp = $param["SuperClassNameRegexp"];
        }

        if (array_key_exists("InterfacesRegexp",$param) and $param["InterfacesRegexp"] !== null) {
            $this->InterfacesRegexp = $param["InterfacesRegexp"];
        }

        if (array_key_exists("AnnotationsRegexp",$param) and $param["AnnotationsRegexp"] !== null) {
            $this->AnnotationsRegexp = $param["AnnotationsRegexp"];
        }

        if (array_key_exists("LoaderClassNameRegexp",$param) and $param["LoaderClassNameRegexp"] !== null) {
            $this->LoaderClassNameRegexp = $param["LoaderClassNameRegexp"];
        }
    }
}
