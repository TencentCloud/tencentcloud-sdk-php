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
 * COS 存储源配置
 *
 * @method string getEndpoint() 获取COS 访问 Endpoint
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndpoint(string $Endpoint) 设置COS 访问 Endpoint
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBucketName() 获取COS Bucket 名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBucketName(string $BucketName) 设置COS Bucket 名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBucketPath() 获取已固化的 COS Bucket 路径，不包含模板变量
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBucketPath(string $BucketPath) 设置已固化的 COS Bucket 路径，不包含模板变量
注意：此字段可能返回 null，表示取不到有效值。
 */
class CosSource extends AbstractModel
{
    /**
     * @var string COS 访问 Endpoint
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Endpoint;

    /**
     * @var string COS Bucket 名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BucketName;

    /**
     * @var string 已固化的 COS Bucket 路径，不包含模板变量
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BucketPath;

    /**
     * @param string $Endpoint COS 访问 Endpoint
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BucketName COS Bucket 名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BucketPath 已固化的 COS Bucket 路径，不包含模板变量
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

        if (array_key_exists("BucketPath",$param) and $param["BucketPath"] !== null) {
            $this->BucketPath = $param["BucketPath"];
        }
    }
}
