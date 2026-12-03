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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * COS 存储模板；BucketPathPattern 表达派生规则
 *
 * @method string getEndpoint() 获取<p>COS 访问域名。</p><p>填写 default 时，系统生成默认访问域名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndpoint(string $Endpoint) 设置<p>COS 访问域名。</p><p>填写 default 时，系统生成默认访问域名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBucketName() 获取<p>COS 存储桶名称。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBucketName(string $BucketName) 设置<p>COS 存储桶名称。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBucketPathPattern() 获取<p>COS 存储桶内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBucketPathPattern(string $BucketPathPattern) 设置<p>COS 存储桶内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CosSpec extends AbstractModel
{
    /**
     * @var string <p>COS 访问域名。</p><p>填写 default 时，系统生成默认访问域名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Endpoint;

    /**
     * @var string <p>COS 存储桶名称。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BucketName;

    /**
     * @var string <p>COS 存储桶内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BucketPathPattern;

    /**
     * @param string $Endpoint <p>COS 访问域名。</p><p>填写 default 时，系统生成默认访问域名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BucketName <p>COS 存储桶名称。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BucketPathPattern <p>COS 存储桶内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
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
        if (array_key_exists("Endpoint",$param) and $param["Endpoint"] !== null) {
            $this->Endpoint = $param["Endpoint"];
        }

        if (array_key_exists("BucketName",$param) and $param["BucketName"] !== null) {
            $this->BucketName = $param["BucketName"];
        }

        if (array_key_exists("BucketPathPattern",$param) and $param["BucketPathPattern"] !== null) {
            $this->BucketPathPattern = $param["BucketPathPattern"];
        }
    }
}
